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

    public function edit(TermsCondition $termsCondition): View
    {
        return view('admin.terms-conditions.edit', compact('termsCondition'));
    }

    public function update(UpdateTermsConditionRequest $request, TermsCondition $termsCondition): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $termsCondition->update($data);

        return redirect()->route('admin.terms-conditions.index')->with('success', 'Terms & conditions updated successfully.');
    }

    public function destroy(TermsCondition $termsCondition): RedirectResponse
    {
        $termsCondition->delete();

        return redirect()->route('admin.terms-conditions.index')->with('success', 'Terms & conditions deleted successfully.');
    }
}
