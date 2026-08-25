@props(['icon' => 'inbox', 'title' => 'Nothing here yet', 'description' => null, 'actionLabel' => null, 'actionUrl' => null])

<div class="empty-state">
    <div class="empty-icon">
        <i class="bi bi-{{ $icon }}"></i>
    </div>
    <h5 class="fw-bold mb-1">{{ $title }}</h5>
    @if ($description)
        <p class="mb-3">{{ $description }}</p>
    @endif
    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>{{ $actionLabel }}
        </a>
    @endif
</div>
