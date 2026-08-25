<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFollowUpRequest;
use App\Http\Requests\Admin\UpdateFollowUpRequest;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function index(Request $request): View
    {
        $followUps = FollowUp::query()
            ->with(['customer', 'quotation', 'assignee'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')), fn ($q) => $q->where('status', 'pending'))
            ->when($request->filled('assigned_to'), fn ($q) => $q->where('assigned_to', $request->integer('assigned_to')))
            ->orderBy('follow_up_date')
            ->paginate(15)
            ->withQueryString();

        $users = User::query()
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('company_id', $request->user()->company_id))
            ->orderBy('name')
            ->get();

        return view('admin.follow-ups.index', compact('followUps', 'users'));
    }

    public function create(Request $request): View
    {
        return view('admin.follow-ups.create', array_merge($this->formData($request), [
            'followUp' => new FollowUp(['quotation_id' => $request->integer('quotation_id') ?: null, 'customer_id' => $request->integer('customer_id') ?: null]),
        ]));
    }

    public function store(StoreFollowUpRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['company_id'] = Customer::findOrFail($data['customer_id'])->company_id;

        FollowUp::create($data);

        return redirect()->route('admin.follow-ups.index')->with('success', 'Follow-up created successfully.');
    }

    public function edit(Request $request, FollowUp $followUp): View
    {
        return view('admin.follow-ups.edit', array_merge($this->formData($request), ['followUp' => $followUp]));
    }

    public function update(UpdateFollowUpRequest $request, FollowUp $followUp): RedirectResponse
    {
        $followUp->update($request->validated());

        return redirect()->route('admin.follow-ups.index')->with('success', 'Follow-up updated successfully.');
    }

    public function destroy(FollowUp $followUp): RedirectResponse
    {
        $followUp->delete();

        return redirect()->route('admin.follow-ups.index')->with('success', 'Follow-up deleted successfully.');
    }

    private function formData(Request $request): array
    {
        return [
            'customers' => Customer::where('status', true)->orderBy('name')->get(),
            'quotations' => Quotation::with('customer')->latest()->limit(200)->get(),
            'users' => User::query()
                ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('company_id', $request->user()->company_id))
                ->orderBy('name')
                ->get(),
        ];
    }
}
