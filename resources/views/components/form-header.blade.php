@props(['icon' => null, 'title', 'description' => null, 'back' => null, 'color' => 'primary'])

<div class="page-header mb-4 fade-in-up">
    <div class="d-flex align-items-center gap-3">
        @if ($icon)
            <span class="page-header-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
        @endif
        <div>
            @if ($back)
                <a href="{{ $back }}" class="text-secondary text-decoration-none d-inline-flex align-items-center gap-1 mb-1" style="font-size:.78rem;">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            @endif
            <div class="page-header-title">{{ $title }}</div>
            @if ($description)
                <p class="text-secondary small mb-0">{{ $description }}</p>
            @endif
        </div>
    </div>
</div>
