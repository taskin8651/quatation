<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreModuleRequest;
use App\Http\Requests\Admin\UpdateModuleRequest;
use App\Models\Category;
use App\Models\CustomField;
use App\Models\ItemCustomField;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        $modules = Module::query()
            ->with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->withCount('items')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.modules.index', compact('modules', 'categories'));
    }

    public function create(): View
    {
        $module = new Module;
        $categories = Category::where('status', true)->orderBy('name')->get();
        $customFields = CustomField::where('status', true)->orderBy('label')->get();

        return view('admin.modules.create', compact('module', 'categories', 'customFields'));
    }

    public function store(StoreModuleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);
        $data['created_by'] = $request->user()->id;
        $data['company_id'] = Category::findOrFail($data['category_id'])->company_id;

        $module = Module::create($data);
        $this->syncCustomFields($module, $request->input('custom_field_ids', []));

        return redirect()->route('admin.modules.index')->with('success', 'Module created successfully.');
    }

    public function edit(Request $request, Module $module): View
    {
        $this->ensureAccess($request, $module);

        $categories = Category::where('status', true)->orderBy('name')->get();
        $customFields = CustomField::where('status', true)->orderBy('label')->get();
        $assignedFieldIds = $module->customFieldAssignments()->pluck('custom_field_id')->all();

        return view('admin.modules.edit', compact('module', 'categories', 'customFields', 'assignedFieldIds'));
    }

    public function update(UpdateModuleRequest $request, Module $module): RedirectResponse
    {
        $this->ensureAccess($request, $module);

        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['status'] = $request->boolean('status', true);

        $module->update($data);
        $this->syncCustomFields($module, $request->input('custom_field_ids', []));

        return redirect()->route('admin.modules.index')->with('success', 'Module updated successfully.');
    }

    public function destroy(Request $request, Module $module): RedirectResponse
    {
        $this->ensureAccess($request, $module);

        $module->delete();

        return redirect()->route('admin.modules.index')->with('success', 'Module deleted successfully.');
    }

    private function ensureAccess(Request $request, Module $module): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $module->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default module.'
        );
    }

    private function syncCustomFields(Module $module, array $customFieldIds): void
    {
        $module->customFieldAssignments()->delete();

        foreach (array_values($customFieldIds) as $index => $customFieldId) {
            ItemCustomField::create([
                'fieldable_type' => Module::class,
                'fieldable_id' => $module->id,
                'custom_field_id' => $customFieldId,
                'sort_order' => $index,
            ]);
        }
    }
}
