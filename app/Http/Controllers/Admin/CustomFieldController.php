<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomFieldRequest;
use App\Http\Requests\Admin\UpdateCustomFieldRequest;
use App\Models\CustomField;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomFieldController extends Controller
{
    public function index(Request $request): View
    {
        $customFields = CustomField::query()
            ->when($request->filled('search'), fn ($q) => $q->where('label', 'like', '%'.$request->string('search').'%'))
            ->withCount('options')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->paginate(15)
            ->withQueryString();

        return view('admin.custom-fields.index', compact('customFields'));
    }

    public function create(): View
    {
        return view('admin.custom-fields.create', ['customField' => new CustomField]);
    }

    public function store(StoreCustomFieldRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_required'] = $request->boolean('is_required');
        $data['status'] = $request->boolean('status', true);
        unset($data['options']);

        $customField = CustomField::create($data);
        $this->syncOptions($customField, $request->input('options', []));

        return redirect()->route('admin.custom-fields.index')->with('success', 'Custom field created successfully.');
    }

    public function edit(Request $request, CustomField $customField): View
    {
        $this->ensureAccess($request, $customField);

        $customField->load('options');

        return view('admin.custom-fields.edit', compact('customField'));
    }

    public function update(UpdateCustomFieldRequest $request, CustomField $customField): RedirectResponse
    {
        $this->ensureAccess($request, $customField);

        $data = $request->validated();
        $data['is_required'] = $request->boolean('is_required');
        $data['status'] = $request->boolean('status', true);
        unset($data['options']);

        $customField->update($data);
        $this->syncOptions($customField, $request->input('options', []));

        return redirect()->route('admin.custom-fields.index')->with('success', 'Custom field updated successfully.');
    }

    public function destroy(Request $request, CustomField $customField): RedirectResponse
    {
        $this->ensureAccess($request, $customField);

        $customField->delete();

        return redirect()->route('admin.custom-fields.index')->with('success', 'Custom field deleted successfully.');
    }

    private function ensureAccess(Request $request, CustomField $customField): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $customField->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default custom field.'
        );
    }

    private function syncOptions(CustomField $customField, array $options): void
    {
        $customField->options()->delete();

        foreach (array_values($options) as $index => $option) {
            if (empty($option['label'])) {
                continue;
            }

            $customField->options()->create([
                'label' => $option['label'],
                'value' => $option['value'] ?? $option['label'],
                'sort_order' => $index,
            ]);
        }
    }
}
