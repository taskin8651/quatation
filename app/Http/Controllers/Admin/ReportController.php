<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $overview = [
            'total_quotations' => Quotation::count(),
            'total_value' => Quotation::sum('grand_total'),
            'accepted_value' => Quotation::where('status', 'accepted')->sum('grand_total'),
            'active_customers' => Customer::has('quotations')->count(),
        ];

        return view('admin.reports.index', compact('overview'));
    }

    public function quotations(Request $request): View
    {
        $query = Quotation::query()
            ->with(['customer', 'creator'])
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->integer('customer_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('created_by', $request->integer('user_id')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('quotation_date', '<=', $request->date('date_to')));

        $stats = [
            'count' => (clone $query)->count(),
            'total_value' => (clone $query)->sum('grand_total'),
            'accepted_count' => (clone $query)->where('status', 'accepted')->count(),
            'accepted_value' => (clone $query)->where('status', 'accepted')->sum('grand_total'),
        ];

        $quotations = $query->latest('quotation_date')->paginate(20)->withQueryString();

        $customers = Customer::orderBy('name')->get();
        $users = User::query()
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('company_id', $request->user()->company_id))
            ->orderBy('name')
            ->get();

        return view('admin.reports.quotations', compact('quotations', 'customers', 'users', 'stats'));
    }

    public function sales(Request $request): View
    {
        $query = Quotation::query()
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('quotation_date', '<=', $request->date('date_to')));

        $summary = [
            'total_count' => (clone $query)->count(),
            'total_value' => (clone $query)->sum('grand_total'),
            'accepted_count' => (clone $query)->where('status', 'accepted')->count(),
            'accepted_value' => (clone $query)->where('status', 'accepted')->sum('grand_total'),
            'rejected_count' => (clone $query)->where('status', 'rejected')->count(),
            'rejected_value' => (clone $query)->where('status', 'rejected')->sum('grand_total'),
            'pending_count' => (clone $query)->whereIn('status', ['draft', 'sent', 'viewed'])->count(),
            'pending_value' => (clone $query)->whereIn('status', ['draft', 'sent', 'viewed'])->sum('grand_total'),
        ];

        $monthly = (clone $query)
            ->selectRaw("DATE_FORMAT(quotation_date, '%Y-%m') as month, count(*) as total_count, sum(grand_total) as total_value, sum(case when status = 'accepted' then grand_total else 0 end) as accepted_value")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.sales', compact('summary', 'monthly'));
    }

    public function customers(Request $request): View
    {
        $customers = Customer::query()
            ->withCount('quotations')
            ->withCount(['quotations as accepted_count' => fn ($q) => $q->where('status', 'accepted')])
            ->withSum('quotations', 'grand_total')
            ->withSum(['quotations as accepted_value' => fn ($q) => $q->where('status', 'accepted')], 'grand_total')
            ->having('quotations_count', '>', 0)
            ->orderByDesc('quotations_sum_grand_total')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total_customers' => $customers->total(),
            'total_value' => Quotation::sum('grand_total'),
            'accepted_value' => Quotation::where('status', 'accepted')->sum('grand_total'),
        ];

        return view('admin.reports.customers', compact('customers', 'stats'));
    }

    public function services(Request $request): View
    {
        $base = QuotationItem::query()
            ->join('quotations', 'quotations.id', '=', 'quotation_items.quotation_id')
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('quotations.company_id', $request->user()->company_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('quotations.quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('quotations.quotation_date', '<=', $request->date('date_to')));

        $totals = (clone $base)
            ->selectRaw('count(distinct quotation_items.name) as unique_items, sum(quotation_items.total) as total_revenue, sum(quotation_items.quantity) as total_quantity')
            ->first();

        $items = (clone $base)
            ->selectRaw('quotation_items.name, count(*) as times_quoted, sum(quotation_items.quantity) as total_quantity, sum(quotation_items.total) as revenue')
            ->groupBy('quotation_items.name')
            ->orderByDesc('revenue')
            ->paginate(20)
            ->withQueryString();

        $topRevenue = (float) ((clone $base)
            ->selectRaw('sum(quotation_items.total) as revenue')
            ->groupBy('quotation_items.name')
            ->orderByDesc('revenue')
            ->limit(1)
            ->value('revenue') ?? 0);

        return view('admin.reports.services', compact('items', 'totals', 'topRevenue'));
    }

    public function tax(Request $request): View
    {
        $rows = QuotationItem::query()
            ->join('quotations', 'quotations.id', '=', 'quotation_items.quotation_id')
            ->leftJoin('tax_rates', fn ($join) => $join->on('tax_rates.id', '=', 'quotation_items.tax_rate_id')
                ->on('tax_rates.company_id', '=', 'quotations.company_id'))
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('quotations.company_id', $request->user()->company_id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('quotations.quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('quotations.quotation_date', '<=', $request->date('date_to')))
            ->selectRaw("COALESCE(tax_rates.name, 'No Tax') as tax_name, quotation_items.tax_rate_snapshot as rate, count(*) as line_count, sum(quotation_items.unit_price * quotation_items.quantity - quotation_items.discount_amount) as taxable_amount, sum(quotation_items.tax_amount) as tax_collected")
            ->groupBy('tax_rates.name', 'quotation_items.tax_rate_snapshot')
            ->orderByDesc('tax_collected')
            ->get();

        $totalTaxCollected = $rows->sum('tax_collected');
        $totalTaxable = $rows->sum('taxable_amount');

        return view('admin.reports.tax', compact('rows', 'totalTaxCollected', 'totalTaxable'));
    }

    public function cashFlow(Request $request): View
    {
        $payments = Payment::query()
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('payment_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('payment_date', '<=', $request->date('date_to')));

        $expenses = Expense::query()
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->date('date_to')));

        $totalIn = (clone $payments)->sum('amount');
        $totalOut = (clone $expenses)->sum('amount');

        $summary = [
            'total_in' => $totalIn,
            'total_out' => $totalOut,
            'net' => $totalIn - $totalOut,
        ];

        $monthlyIn = (clone $payments)
            ->selectRaw("DATE_FORMAT(payment_date, '%Y-%m') as month, sum(amount) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyOut = (clone $expenses)
            ->selectRaw("DATE_FORMAT(expense_date, '%Y-%m') as month, sum(amount) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $months = $monthlyIn->keys()->merge($monthlyOut->keys())->unique()->sort()->values();

        $monthly = $months->map(fn ($month) => (object) [
            'month' => $month,
            'total_in' => (float) ($monthlyIn[$month] ?? 0),
            'total_out' => (float) ($monthlyOut[$month] ?? 0),
        ]);

        return view('admin.reports.cash-flow', compact('summary', 'monthly'));
    }
}
