<header class="app-topbar">
    <button type="button" class="btn btn-light btn-sm d-none d-lg-inline-flex" data-toggle="sidebar-collapse" aria-label="Collapse sidebar">
        <i class="bi bi-layout-sidebar"></i>
    </button>
    <button type="button" class="btn btn-light btn-sm d-lg-none" data-toggle="sidebar-mobile" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <div class="flex-grow-1">
        <h1 class="h6 fw-bold mb-0">@yield('page-title', 'Dashboard')</h1>
    </div>

    @if (auth()->user()->company)
        <span class="badge text-bg-light border d-none d-md-inline-flex align-items-center gap-1 py-2 px-3">
            <i class="bi bi-building"></i> {{ auth()->user()->company->name }}
        </span>
    @endif

    <div class="dropdown">
        <button class="btn btn-light d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold" style="width:32px;height:32px;font-size:.8rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            <i class="bi bi-chevron-down small"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign out
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>
