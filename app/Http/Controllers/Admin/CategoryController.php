<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\CustomField;
use App\Models\ItemCustomField;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->withCount(['modules', 'items'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new Category;
        $customFields = CustomField::where('status', true)->orderBy('label')->get();

        return view('admin.categories.create', compact('category', 'customFields'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products/images', 'public');
        }

        $category = Category::create($data);
        $this->syncCustomFields($category, $request->input('custom_field_ids', []));

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Request $request, Category $category): View
    {
        $this->ensureAccess($request, $category);

        $customFields = CustomField::where('status', true)->orderBy('label')->get();
        $assignedFieldIds = $category->customFieldAssignments()->pluck('custom_field_id')->all();

        return view('admin.categories.edit', compact('category', 'customFields', 'assignedFieldIds'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->ensureAccess($request, $category);

        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('products/images', 'public');
        }

        $category->update($data);
        $this->syncCustomFields($category, $request->input('custom_field_ids', []));

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $this->ensureAccess($request, $category);

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function ensureAccess(Request $request, Category $category): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $category->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default category.'
        );
    }

    private function syncCustomFields(Category $category, array $customFieldIds): void
    {
        $category->customFieldAssignments()->delete();

        foreach (array_values($customFieldIds) as $index => $customFieldId) {
            ItemCustomField::create([
                'fieldable_type' => Category::class,
                'fieldable_id' => $category->id,
                'custom_field_id' => $customFieldId,
                'sort_order' => $index,
            ]);
        }
    }
}
