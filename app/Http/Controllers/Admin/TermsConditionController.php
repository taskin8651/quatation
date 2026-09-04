<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTermsConditionRequest;
use App\Http\Requests\Admin\UpdateTermsConditionRequest;
use App\Models\TermsCondition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TermsConditionController extends Controller
{
    public function index(Request $request): View
    {
        $terms = TermsCondition::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->orderBy('type')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.terms-conditions.index', compact('terms'));
    }

    public function create(): View
    {
        return view('admin.terms-conditions.create', ['termsCondition' => new TermsCondition]);
    }

    public function store(StoreTermsConditionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        TermsCondition::create($data);

        return redirect()->route('admin.terms-conditions.index')->with('success', 'Terms & conditions created successfully.');
    }

    public function edit(Request $request, TermsCondition $termsCondition): View
    {
        $this->ensureAccess($request, $termsCondition);

        return view('admin.terms-conditions.edit', compact('termsCondition'));
    }

    public function update(UpdateTermsConditionRequest $request, TermsCondition $termsCondition): RedirectResponse
    {
        $this->ensureAccess($request, $termsCondition);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $termsCondition->update($data);

        return redirect()->route('admin.terms-conditions.index')->with('success', 'Terms & conditions updated successfully.');
    }

    public function destroy(Request $request, TermsCondition $termsCondition): RedirectResponse
    {
        $this->ensureAccess($request, $termsCondition);

        $termsCondition->delete();

        return redirect()->route('admin.terms-conditions.index')->with('success', 'Terms & conditions deleted successfully.');
    }

    private function ensureAccess(Request $request, TermsCondition $termsCondition): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $termsCondition->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default terms & conditions entry.'
        );
    }
}
