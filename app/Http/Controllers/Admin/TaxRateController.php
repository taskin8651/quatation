<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTaxRateRequest;
use App\Http\Requests\Admin\UpdateTaxRateRequest;
use App\Models\TaxRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaxRateController extends Controller
{
    public function index(): View
    {
        $taxRates = TaxRate::orderBy('name')->paginate(15);

        return view('admin.tax-rates.index', compact('taxRates'));
    }

    public function create(): View
    {
        return view('admin.tax-rates.create', ['taxRate' => new TaxRate]);
    }

    public function store(StoreTaxRateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        TaxRate::create($data);

        return redirect()->route('admin.tax-rates.index')->with('success', 'Tax rate created successfully.');
    }

    public function edit(Request $request, TaxRate $taxRate): View
    {
        $this->ensureAccess($request, $taxRate);

        return view('admin.tax-rates.edit', compact('taxRate'));
    }

    public function update(UpdateTaxRateRequest $request, TaxRate $taxRate): RedirectResponse
    {
        $this->ensureAccess($request, $taxRate);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $taxRate->update($data);

        return redirect()->route('admin.tax-rates.index')->with('success', 'Tax rate updated successfully.');
    }

    public function destroy(Request $request, TaxRate $taxRate): RedirectResponse
    {
        $this->ensureAccess($request, $taxRate);

        $taxRate->delete();

        return redirect()->route('admin.tax-rates.index')->with('success', 'Tax rate deleted successfully.');
    }

    private function ensureAccess(Request $request, TaxRate $taxRate): void
    {
        abort_unless(
            $request->user()->isSuperAdmin() || $taxRate->company_id === $request->user()->company_id,
            403,
            'You cannot modify a shared default tax rate.'
        );
    }
}
