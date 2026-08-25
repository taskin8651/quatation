@props(['icon' => null, 'title', 'description' => null, 'count' => null, 'color' => 'primary'])

<div class="page-header mb-4 fade-in-up">
    <div class="d-flex align-items-center gap-3">
        @if ($icon)
            <span class="page-header-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
        @endif
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="page-header-title">{{ $title }}</div>
                @if ($count !== null)
                    <span class="count-pill js-count-up" data-count-to="{{ $count }}">0</span>
                @endif
            </div>
            @if ($description)
                <p class="text-secondary small mb-0">{{ $description }}</p>
            @endif
        </div>
    </div>
    @if (isset($actions))
        <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
    @endif
</div>
