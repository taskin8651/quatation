<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CalculateQuotationRequest;
use App\Http\Requests\Admin\StorePosSaleRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\TaxRate;
use App\Models\TermsCondition;
use App\Services\PosService;
use App\Services\QuotationCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(private readonly QuotationCalculationService $calculationService)
    {
    }

    public function index(): View
    {
        $todaySales = Invoice::whereNull('quotation_id')
            ->whereNull('sales_order_id')
            ->whereDate('invoice_date', now()->toDateString());

        return view('admin.pos.index', [
            'customers' => Customer::where('status', true)->orderBy('name')->get(),
            'categories' => Category::where('status', true)->with(['modules' => fn ($q) => $q->where('status', true)])->orderBy('name')->get(),
            'catalogItems' => Item::where('status', true)->orderBy('name')->get(['id', 'category_id', 'module_id', 'name']),
            'taxRates' => TaxRate::where('status', true)->orderBy('name')->get(),
            'terms' => TermsCondition::where('status', true)->orderBy('type')->get(),
            'todaySalesCount' => (clone $todaySales)->count(),
            'todaySalesTotal' => (clone $todaySales)->sum('grand_total'),
        ]);
    }

    public function calculate(CalculateQuotationRequest $request): JsonResponse
    {
        $calculated = $this->calculationService->recalculate(
            $request->input('items', []),
            $request->only(['discount_type', 'discount_value', 'shipping'])
        );

        return response()->json($calculated);
    }

    public function store(StorePosSaleRequest $request, PosService $posService): RedirectResponse
    {
        $invoice = $posService->sell($request->validated(), $request->user());

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Sale completed successfully.');
    }
}
