<aside class="app-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="brand-mark">Q</div>
        <span>{{ config('app.name') }}</span>
    </a>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>

        @can('pos.create')
            <a href="{{ route('admin.pos.index') }}" class="sidebar-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i><span>Point of Sale</span>
            </a>
        @endcan

        @canany(['company.view', 'customer.view'])
            <div class="sidebar-section-title">Business</div>
            @if (auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.guest-contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.guest-contacts.index') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill"></i><span>Guest Contacts</span>
                </a>
            @endif
            @can('company.view')
                <a href="{{ route('admin.companies.index') }}" class="sidebar-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i><span>Companies</span>
                </a>
            @endcan
            @can('customer.view')
                <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i><span>Customers</span>
                </a>
            @endcan
        @endcanany

        @canany(['category.view', 'module.view', 'item.view', 'customfield.view', 'taxrate.view', 'expense.view'])
            <div class="sidebar-section-title">Catalog</div>
            @can('category.view')
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i><span>Categories</span>
                </a>
            @endcan
            @can('module.view')
                <a href="{{ route('admin.modules.index') }}" class="sidebar-link {{ request()->routeIs('admin.modules.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i><span>Modules</span>
                </a>
            @endcan
            @can('item.view')
                <a href="{{ route('admin.items.index') }}" class="sidebar-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Products &amp; Services</span>
                </a>
            @endcan
            @can('customfield.view')
                <a href="{{ route('admin.custom-fields.index') }}" class="sidebar-link {{ request()->routeIs('admin.custom-fields.*') ? 'active' : '' }}">
                    <i class="bi bi-input-cursor-text"></i><span>Custom Fields</span>
                </a>
            @endcan
            @can('taxrate.view')
                <a href="{{ route('admin.tax-rates.index') }}" class="sidebar-link {{ request()->routeIs('admin.tax-rates.*') ? 'active' : '' }}">
                    <i class="bi bi-percent"></i><span>Tax Rates</span>
                </a>
            @endcan
            @can('expense.view')
                <a href="{{ route('admin.expense-categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.expense-categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i><span>Expense Categories</span>
                </a>
            @endcan
        @endcanany

        @can('quotation.view')
            <div class="sidebar-section-title">Quotations</div>
            <a href="{{ route('admin.quotations.index') }}" class="sidebar-link {{ request()->routeIs('admin.quotations.index') && !request('status') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i><span>All Quotations</span>
            </a>
            @foreach (['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $status => $label)
                <a href="{{ route('admin.quotations.index', ['status' => $status]) }}" class="sidebar-link {{ request('status') === $status ? 'active' : '' }}">
                    <i class="bi bi-circle-fill" style="font-size:.4rem;"></i><span>{{ $label }}</span>
                </a>
            @endforeach
            @can('quotationtemplate.view')
                <a href="{{ route('admin.quotation-templates.index') }}" class="sidebar-link {{ request()->routeIs('admin.quotation-templates.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-ruled"></i><span>Templates</span>
                </a>
            @endcan
            @can('termscondition.view')
                <a href="{{ route('admin.terms-conditions.index') }}" class="sidebar-link {{ request()->routeIs('admin.terms-conditions.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-check"></i><span>Terms &amp; Conditions</span>
                </a>
            @endcan
        @endcan

        @canany(['followup.view', 'salesorder.view', 'invoice.view', 'payment.view', 'receipt.view', 'expense.view'])
            <div class="sidebar-section-title">Business Operations</div>
            @can('followup.view')
                <a href="{{ route('admin.follow-ups.index') }}" class="sidebar-link {{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                    <i class="bi bi-telephone-outbound"></i><span>Follow-ups</span>
                </a>
            @endcan
            @can('salesorder.view')
                <a href="{{ route('admin.sales-orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.sales-orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i><span>Sales Orders</span>
                </a>
            @endcan
            @can('invoice.view')
                <a href="{{ route('admin.invoices.index') }}" class="sidebar-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet"></i><span>Invoices</span>
                </a>
            @endcan
            @can('payment.view')
                <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i><span>Payments</span>
                </a>
            @endcan
            @can('receipt.view')
                <a href="{{ route('admin.receipts.index') }}" class="sidebar-link {{ request()->routeIs('admin.receipts.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i><span>Receipts</span>
                </a>
            @endcan
            @can('expense.view')
                <a href="{{ route('admin.expenses.index') }}" class="sidebar-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i><span>Expenses</span>
                </a>
            @endcan
        @endcanany

        @can('report.view')
            <div class="sidebar-section-title">Reports</div>
            <a href="{{ route('admin.reports.quotations') }}" class="sidebar-link {{ request()->routeIs('admin.reports.quotations') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i><span>Quotation Reports</span>
            </a>
            <a href="{{ route('admin.reports.customers') }}" class="sidebar-link {{ request()->routeIs('admin.reports.customers') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i><span>Customer Reports</span>
            </a>
            <a href="{{ route('admin.reports.sales') }}" class="sidebar-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i><span>Sales Reports</span>
            </a>
            <a href="{{ route('admin.reports.tax') }}" class="sidebar-link {{ request()->routeIs('admin.reports.tax') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Tax Reports</span>
            </a>
            <a href="{{ route('admin.reports.services') }}" class="sidebar-link {{ request()->routeIs('admin.reports.services') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i><span>Service Reports</span>
            </a>
            <a href="{{ route('admin.reports.cash-flow') }}" class="sidebar-link {{ request()->routeIs('admin.reports.cash-flow') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i><span>Cash Flow</span>
            </a>
        @endcan

        @canany(['user.view', 'role.view', 'activity-log.view'])
            <div class="sidebar-section-title">Administration</div>
            @can('user.view')
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i><span>Users</span>
                </a>
            @endcan
            @can('role.view')
                <a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i><span>Roles</span>
                </a>
                <a href="{{ route('admin.permissions.index') }}" class="sidebar-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                    <i class="bi bi-key"></i><span>Permissions</span>
                </a>
            @endcan
            @can('activity-log.view')
                <a href="{{ route('admin.activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i><span>Activity Logs</span>
                </a>
            @endcan
        @endcanany

        @can('settings.view')
            <div class="sidebar-section-title">Settings</div>
            <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i><span>Settings</span>
            </a>
        @endcan
    </nav>
</aside>
<div class="sidebar-backdrop"></div>
