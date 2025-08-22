<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-header text-center p-3">
        <div class="logo fs-2 text-white">
            <i class="fas fa-hospital-symbol"></i>
        </div>
        <h3 class="fw-bold mb-0">Klinik Sehat</h3>
        <small>Admin Dashboard</small>
    </div>

    <div class="sidebar-nav p-3">
        <div class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Reservasi
            </a>
        </div>
        <div class="nav-item">
           <a href="{{ route('admin.patients.index') }}" class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Pasien
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.doctors.index') }}" class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                <i class="fas fa-user-md"></i> Data Dokter
            </a>
        </div>
        <div class="nav-item">
           <a href="{{ route('admin.schedule.index') }}" class="nav-link {{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i> Jadwal Praktik
            </a>
        </div>
        <div class="nav-item">
           <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="fas fa-stethoscope"></i> Layanan/Poli
            </a>
        </div>
        <div class="nav-divider my-2 border-top"></div>
        <div class="nav-item">
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
        </div>
        <div class="nav-item">
          <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
        </div>
        <div class="nav-divider my-2 border-top"></div>
        <div class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link text-danger"> 
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>
