<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-header text-center p-3">
        <div class="logo fs-2 text-white">
            <i class="fas fa-hospital-symbol"></i>
        </div>
        <h3 class="fw-bold mb-0">Klinik Sehat</h3>
        <small>Doctor Dashboard</small>
    </div>

    <div class="sidebar-nav p-3">
        <div class="nav-item">
            <a href="{{ route('admin_doctor.reservations.index') }}" class="nav-link {{ request()->routeIs('admin_doctor.reservations.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Reservasi
            </a>
        </div>
        <div class="nav-item">
           <a href="{{ route('admin_doctor.patients.index') }}" class="nav-link {{ request()->routeIs('admin_doctor.patients.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Pasien
            </a>
        </div>
        
    </div>
</nav>
