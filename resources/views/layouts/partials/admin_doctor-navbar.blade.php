<!-- Header -->
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title" id="pageTitle">@yield('title')</h1>
        <p class="page-subtitle" id="pageSubtitle">@yield('subtitle')</p>
    </div>
    <div class="user-info d-flex align-items-center gap-3">
        <div class="text-end me-2">
            <div class="fw-bold">Dr. Admin</div>
            <small class="text-muted">Administrator</small>
        </div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar">
                    <i class="fas fa-user fa-lg"></i>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
    