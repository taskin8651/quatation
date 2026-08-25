@props(['route'])

@if (count(request()->except('page')) > 0)
    <a href="{{ $route }}" class="btn btn-link text-danger text-decoration-none small fw-semibold">
        <i class="bi bi-x-circle me-1"></i>Clear filters
    </a>
@endif
