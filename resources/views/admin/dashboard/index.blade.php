@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $acceptanceRate = $stats['total'] > 0 ? round(($stats['accepted'] / $stats['total']) * 100) : 0;

        $quickActions = [
            ['label' => 'New Quotation', 'icon' => 'file-earmark-plus', 'route' => 'admin.quotations.create', 'perm' => 'quotation.create'],
            ['label' => 'New Customer', 'icon' => 'person-plus', 'route' => 'admin.customers.create', 'perm' => 'customer.create'],
            ['label' => 'Add Follow-up', 'icon' => 'telephone-outbound', 'route' => 'admin.follow-ups.create', 'perm' => 'followup.create'],
            ['label' => 'New Item', 'icon' => 'box-seam', 'route' => 'admin.items.create', 'perm' => 'item.create'],
        ];

        $statusSegments = [
            ['key' => 'accepted', 'label' => 'Accepted', 'color' => '#16a34a'],
            ['key' => 'sent', 'label' => 'Sent', 'color' => '#0891b2'],
            ['key' => 'viewed', 'label' => 'Viewed', 'color' => '#4f46e5'],
            ['key' => 'draft', 'label' => 'Draft', 'color' => '#94a3b8'],
            ['key' => 'rejected', 'label' => 'Rejected', 'color' => '#dc2626'],
            ['key' => 'expired', 'label' => 'Expired', 'color' => '#d97706'],
            ['key' => 'cancelled', 'label' => 'Cancelled', 'color' => '#334155'],
        ];

        $activityMeta = [
            'created' => ['icon' => 'plus-circle', 'color' => 'success'],
            'updated' => ['icon' => 'pencil', 'color' => 'primary'],
            'deleted' => ['icon' => 'trash', 'color' => 'danger'],
            'login' => ['icon' => 'box-arrow-in-right', 'color' => 'secondary'],
            'logout' => ['icon' => 'box-arrow-right', 'color' => 'secondary'],
            'sent' => ['icon' => 'send', 'color' => 'info'],
            'emailed' => ['icon' => 'envelope', 'color' => 'info'],
            'accepted' => ['icon' => 'check-circle', 'color' => 'success'],
            'rejected' => ['icon' => 'x-circle', 'color' => 'danger'],
            'viewed' => ['icon' => 'eye', 'color' => 'primary'],
            'downloaded' => ['icon' => 'download', 'color' => 'secondary'],
        ];
    @endphp

    <div class="page-hero mb-4">
        <div class="hero-content d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="opacity-75 small fw-semibold mb-1">{{ now()->format('l, d M Y') }}</div>
                <h3 class="fw-bold mb-1">{{ $greeting }}, {{ explode(' ', auth()->user()->name)[0] }} 👋</h3>
                <p class="mb-0 opacity-90">
                    You have <strong>{{ $stats['draft'] }}</strong> draft{{ $stats['draft'] === 1 ? '' : 's' }} and
                    <strong>{{ $stats['pending_followups'] }}</strong> pending follow-up{{ $stats['pending_followups'] === 1 ? '' : 's' }} waiting on you.
                </p>
            </div>
            <div class="d-flex align-items-center gap-4">
                <div class="text-center">
                    <div class="fs-2 fw-bold tnum js-count-up" data-count-to="{{ $acceptanceRate }}" data-count-suffix="%">0%</div>
                    <div class="small opacity-75">Acceptance rate</div>
                </div>
                @can('quotation.create')
                    <a href="{{ route('admin.quotations.create') }}" class="btn btn-light fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i>New Quotation
                    </a>
                @endcan
            </div>
        </div>

        <div class="hero-content d-flex flex-wrap gap-2 mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,.18);">
            @foreach ($quickActions as $action)
                @can($action['perm'])
                    <a href="{{ route($action['route']) }}" class="quick-action-chip">
                        <i class="bi bi-{{ $action['icon'] }}"></i>{{ $action['label'] }}
                    </a>
                @endcan
            @endforeach
        </div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['label' => 'Total Quotations', 'value' => $stats['total'], 'icon' => 'file-earmark-text', 'color' => 'primary'],
                ['label' => 'Draft', 'value' => $stats['draft'], 'icon' => 'pencil-square', 'color' => 'secondary'],
                ['label' => 'Sent', 'value' => $stats['sent'], 'icon' => 'send', 'color' => 'info'],
                ['label' => 'Accepted', 'value' => $stats['accepted'], 'icon' => 'check-circle', 'color' => 'success'],
                ['label' => 'Rejected', 'value' => $stats['rejected'], 'icon' => 'x-circle', 'color' => 'danger'],
                ['label' => 'Expired', 'value' => $stats['expired'], 'icon' => 'hourglass-split', 'color' => 'warning'],
            ];
        @endphp
        @foreach ($cards as $card)
            <div class="col-6 col-lg-2">
                <div class="stat-card h-100">
                    <div class="stat-icon bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }} mb-2">
                        <i class="bi bi-{{ $card['icon'] }}"></i>
                    </div>
                    <div class="stat-value" data-count-to="{{ $card['value'] }}">0</div>
                    <div class="text-secondary small">{{ $card['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Quotation Pipeline</h6>
                <span class="text-secondary small">{{ $stats['total'] }} total</span>
            </div>
            @if ($stats['total'] === 0)
                <div class="text-secondary small">No quotations yet — the pipeline will fill in as you create them.</div>
            @else
                <div class="status-bar mb-3">
                    @foreach ($statusSegments as $segment)
                        @php $pct = $stats['total'] > 0 ? ($stats[$segment['key']] / $stats['total']) * 100 : 0; @endphp
                        @if ($pct > 0)
                            <div class="status-bar-segment" style="width:{{ $pct }}%;background:{{ $segment['color'] }};" title="{{ $segment['label'] }}: {{ $stats[$segment['key']] }}"></div>
                        @endif
                    @endforeach
                </div>
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($statusSegments as $segment)
                        @if ($stats[$segment['key']] > 0)
                            <div class="d-flex align-items-center gap-2 small">
                                <span class="rounded-circle d-inline-block" style="width:8px;height:8px;background:{{ $segment['color'] }};"></span>
                                <span class="text-secondary">{{ $segment['label'] }}</span>
                                <span class="fw-semibold tnum">{{ $stats[$segment['key']] }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-danger-subtle text-danger mb-2"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="stat-value" data-count-to="{{ $finance['outstanding'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Outstanding Amount</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-warning-subtle text-warning mb-2"><i class="bi bi-alarm"></i></div>
                <div class="stat-value" data-count-to="{{ $finance['overdue'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Overdue ({{ $finance['overdue_count'] }} invoice{{ $finance['overdue_count'] === 1 ? '' : 's' }})</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-success-subtle text-success mb-2"><i class="bi bi-cash-coin"></i></div>
                <div class="stat-value" data-count-to="{{ $finance['collected_this_month'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Collected This Month</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card h-100">
                <div class="stat-icon bg-primary-subtle text-primary mb-2"><i class="bi bi-receipt"></i></div>
                <div class="stat-value" data-count-to="{{ $finance['invoiced_this_month'] }}" data-count-prefix="₹">₹0</div>
                <div class="text-secondary small">Invoiced This Month</div>
            </div>
        </div>
        @can('expense.view')
            <div class="col-md-3 col-6">
                <div class="stat-card h-100">
                    <div class="stat-icon {{ $finance['net_cash_flow_this_month'] >= 0 ? 'bg-teal-subtle text-teal' : 'bg-warning-subtle text-warning' }} mb-2"><i class="bi bi-arrow-left-right"></i></div>
                    <div class="stat-value" data-count-to="{{ $finance['net_cash_flow_this_month'] }}" data-count-prefix="₹">₹0</div>
                    <div class="text-secondary small">Net Cash Flow This Month</div>
                </div>
            </div>
        @endcan
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Quotation Trend</h6>
                        <span class="badge text-bg-light border">Last 6 months</span>
                    </div>
                    <canvas id="trendChart" height="90"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Accepted vs Rejected</h6>
                    <canvas id="statusChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Top Services / Products</h6></div>
                <div class="card-body p-0">
                    @if ($topItems->isEmpty())
                        <x-empty-state icon="box-seam" title="No data yet" description="Top items appear once you create quotations." />
                    @else
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead><tr><th class="ps-4">Item</th><th>Times Quoted</th><th class="text-end pe-4">Revenue</th></tr></thead>
                                <tbody>
                                    @foreach ($topItems as $item)
                                        <tr>
                                            <td class="ps-4">{{ $item->name }}</td>
                                            <td>{{ $item->times_quoted }}</td>
                                            <td class="text-end pe-4 tnum">₹{{ number_format($item->revenue, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Top Customers</h6></div>
                <div class="card-body p-0">
                    @if ($topCustomers->isEmpty())
                        <x-empty-state icon="people" title="No data yet" description="Top customers appear once you create quotations." />
                    @else
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead><tr><th class="ps-4">Customer</th><th>Quotations</th><th class="text-end pe-4">Value</th></tr></thead>
                                <tbody>
                                    @foreach ($topCustomers as $customer)
                                        <tr>
                                            <td class="ps-4">{{ $customer->name }}</td>
                                            <td>{{ $customer->quotation_count }}</td>
                                            <td class="text-end pe-4 tnum">₹{{ number_format($customer->total_value, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Recent Quotations</h6></div>
                <div class="list-group list-group-flush">
                    @forelse ($recentQuotations as $q)
                        <a href="{{ route('admin.quotations.show', $q) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fw-bold flex-shrink-0" style="width:34px;height:34px;font-size:.75rem;">
                                    {{ strtoupper(substr($q->customer->name, 0, 2)) }}
                                </span>
                                <div class="text-truncate">
                                    <div class="fw-semibold text-truncate">{{ $q->quotation_number }}</div>
                                    <div class="text-secondary small text-truncate">{{ $q->customer->name }}</div>
                                </div>
                            </div>
                            <x-status-badge :status="$q->status" />
                        </a>
                    @empty
                        <div class="p-4 text-secondary small">No quotations yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Upcoming Follow-ups</h6>
                    <a href="{{ route('admin.follow-ups.index') }}" class="small text-decoration-none">View all</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($upcomingFollowUps as $followUp)
                        <a href="{{ route('admin.follow-ups.edit', $followUp) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning flex-shrink-0" style="width:34px;height:34px;">
                                    <i class="bi bi-telephone-outbound"></i>
                                </span>
                                <div class="text-truncate">
                                    <div class="fw-semibold text-truncate">{{ $followUp->customer->name }}</div>
                                    <div class="text-secondary small text-truncate">{{ $followUp->quotation->quotation_number ?? 'General follow-up' }}</div>
                                </div>
                            </div>
                            <span class="small fw-semibold {{ $followUp->follow_up_date->isPast() ? 'text-danger' : 'text-secondary' }} flex-shrink-0">
                                {{ $followUp->follow_up_date->isToday() ? 'Today' : $followUp->follow_up_date->format('d M') }}
                            </span>
                        </a>
                    @empty
                        <div class="p-4 text-secondary small">No pending follow-ups. You're all caught up!</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Recent Activity</h6></div>
                <div class="list-group list-group-flush">
                    @forelse ($recentActivity as $log)
                        @php $meta = $activityMeta[$log->action] ?? ['icon' => 'dot', 'color' => 'secondary']; @endphp
                        <div class="list-group-item d-flex align-items-start gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-{{ $meta['color'] }}-subtle text-{{ $meta['color'] }} flex-shrink-0" style="width:30px;height:30px;font-size:.8rem;">
                                <i class="bi bi-{{ $meta['icon'] }}"></i>
                            </span>
                            <div class="min-w-0">
                                <div class="small text-truncate">
                                    <strong>{{ $log->user->name ?? 'System' }}</strong>
                                    {{ $log->description ?? (ucfirst($log->action).' '.str_replace('_', ' ', \Illuminate\Support\Str::singular($log->module))) }}
                                </div>
                                <div class="text-secondary" style="font-size:.72rem;">{{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-secondary small">No activity recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-transparent"><h6 class="fw-bold mb-0">Recently Added Customers</h6></div>
        <div class="row g-0">
            @forelse ($recentCustomers as $customer)
                <div class="col-6 col-md">
                    <a href="{{ route('admin.customers.show', $customer) }}" class="d-block text-decoration-none p-3 border-end border-top-0 h-100">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary-subtle text-secondary fw-bold mb-2" style="width:38px;height:38px;font-size:.8rem;">
                            {{ strtoupper(substr($customer->name, 0, 2)) }}
                        </span>
                        <div class="fw-semibold text-truncate small text-dark">{{ $customer->name }}</div>
                        <div class="text-secondary text-capitalize" style="font-size:.72rem;">{{ $customer->customer_type }}</div>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="p-4 text-secondary small">No customers yet.</div></div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Chart.defaults.font.family = "'Plus Jakarta Sans', 'Inter', sans-serif";

        const trendGradient = document.getElementById('trendChart').getContext('2d').createLinearGradient(0, 0, 0, 220);
        trendGradient.addColorStop(0, '#6a63f6');
        trendGradient.addColorStop(1, '#4f46e5');

        new Chart(document.getElementById('trendChart'), {
            data: {
                labels: @json($trendLabels),
                datasets: [
                    { type: 'bar', label: 'Quotations', data: @json($trendCounts), backgroundColor: trendGradient, borderRadius: 8, maxBarThickness: 36, yAxisID: 'y' },
                    { type: 'line', label: 'Value (₹)', data: @json($trendValues), borderColor: '#16a34a', backgroundColor: '#16a34a', tension: 0.35, yAxisID: 'y1', pointRadius: 3, pointBackgroundColor: '#16a34a' },
                ],
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f0f1f7' }, title: { display: true, text: 'Count' } },
                    y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { callback: (v) => '₹' + v.toLocaleString('en-IN') } },
                    x: { grid: { display: false } },
                },
            },
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Accepted', 'Rejected'],
                datasets: [{ data: [{{ $stats['accepted'] }}, {{ $stats['rejected'] }}], backgroundColor: ['#16a34a', '#dc2626'], borderWidth: 0, hoverOffset: 6 }],
            },
            options: { responsive: true, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } } },
        });
    });
</script>
@endpush
