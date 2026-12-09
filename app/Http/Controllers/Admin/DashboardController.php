<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\FollowUp;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $counts = Quotation::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => $counts->sum(),
            'draft' => $counts->get('draft', 0),
            'sent' => $counts->get('sent', 0),
            'accepted' => $counts->get('accepted', 0),
            'rejected' => $counts->get('rejected', 0),
            'expired' => $counts->get('expired', 0),
            'cancelled' => $counts->get('cancelled', 0),
            'viewed' => $counts->get('viewed', 0),
            'total_value' => Quotation::sum('grand_total'),
            'accepted_value' => Quotation::where('status', 'accepted')->sum('grand_total'),
            'pending_followups' => FollowUp::where('status', 'pending')->count(),
        ];

        $trend = Quotation::query()
            ->selectRaw("DATE_FORMAT(quotation_date, '%Y-%m') as month, count(*) as total, sum(grand_total) as value")
            ->where('quotation_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        $trendByMonth = $trend->keyBy('month');

        $trendLabels = $months->map(fn ($m) => \Carbon\Carbon::createFromFormat('Y-m', $m)->format('M Y'));
        $trendCounts = $months->map(fn ($m) => (int) ($trendByMonth[$m]->total ?? 0));
        $trendValues = $months->map(fn ($m) => (float) ($trendByMonth[$m]->value ?? 0));

        $topItems = QuotationItem::query()
            ->join('quotations', 'quotations.id', '=', 'quotation_items.quotation_id')
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('quotations.company_id', $user->company_id))
            ->selectRaw('quotation_items.name, count(*) as times_quoted, sum(quotation_items.total) as revenue')
            ->groupBy('quotation_items.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        $topCustomers = Quotation::query()
            ->join('customers', fn ($join) => $join->on('customers.id', '=', 'quotations.customer_id')
                ->on('customers.company_id', '=', 'quotations.company_id'))
            ->selectRaw('customers.id, customers.name, count(*) as quotation_count, sum(quotations.grand_total) as total_value')
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('total_value')
            ->limit(5)
            ->get();

        $recentQuotations = Quotation::with('customer')->latest()->limit(5)->get();
        $recentAccepted = Quotation::with('customer')->where('status', 'accepted')->latest('accepted_at')->limit(5)->get();
        $recentCustomers = Customer::latest()->limit(5)->get();

        $unpaidInvoices = Invoice::whereNotIn('status', ['paid', 'cancelled', 'draft']);
        $collectedThisMonth = Payment::whereMonth('payment_date', now()->month)->whereYear('payment_date', now()->year)->sum('amount');
        $expensesThisMonth = Expense::whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount');
        $finance = [
            'outstanding' => (clone $unpaidInvoices)->sum('grand_total') - (clone $unpaidInvoices)->sum('paid_amount'),
            'overdue' => Invoice::whereNotIn('status', ['paid', 'cancelled'])
                ->whereDate('due_date', '<', now())
                ->get()
                ->sum(fn (Invoice $i) => $i->balanceDue()),
            'overdue_count' => Invoice::whereNotIn('status', ['paid', 'cancelled'])->whereDate('due_date', '<', now())->count(),
            'collected_this_month' => $collectedThisMonth,
            'invoiced_this_month' => Invoice::whereMonth('invoice_date', now()->month)->whereYear('invoice_date', now()->year)->sum('grand_total'),
            'expenses_this_month' => $expensesThisMonth,
            'net_cash_flow_this_month' => $collectedThisMonth - $expensesThisMonth,
        ];

        $upcomingFollowUps = FollowUp::with('customer')
            ->where('status', 'pending')
            ->orderBy('follow_up_date')
            ->limit(5)
            ->get();

        $recentActivity = ActivityLog::with('user')->latest('created_at')->limit(8)->get();

        return view('admin.dashboard.index', [
            'stats' => $stats,
            'trendLabels' => $trendLabels,
            'trendCounts' => $trendCounts,
            'trendValues' => $trendValues,
            'topItems' => $topItems,
            'topCustomers' => $topCustomers,
            'recentQuotations' => $recentQuotations,
            'recentAccepted' => $recentAccepted,
            'recentCustomers' => $recentCustomers,
            'finance' => $finance,
            'upcomingFollowUps' => $upcomingFollowUps,
            'recentActivity' => $recentActivity,
        ]);
    }
}
