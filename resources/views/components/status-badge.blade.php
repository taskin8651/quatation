@props(['status'])

@php
    $map = [
        'draft' => 'secondary',
        'sent' => 'info',
        'viewed' => 'primary',
        'accepted' => 'success',
        'rejected' => 'danger',
        'expired' => 'warning',
        'cancelled' => 'dark',
        'active' => 'success',
        'inactive' => 'secondary',
        'draft' => 'secondary',
        'confirmed' => 'info',
        'completed' => 'success',
        'paid' => 'success',
        'partially_paid' => 'warning',
        'overdue' => 'danger',
        'pending' => 'warning',
    ];
    $variant = $map[$status] ?? 'secondary';
@endphp

<span class="status-pill text-bg-{{ $variant }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
