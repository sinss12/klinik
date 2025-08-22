<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Klinik Sehat</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #10b981, #34d399);
            min-height: 100vh;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px 20px;
            background: linear-gradient(135deg, #059669, #10b981);
            text-align: center;
            color: white;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #374151;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1));
            border-left-color: #10b981;
            color: #059669;
            transform: translateX(5px);
        }

        .menu-item i {
            width: 20px;
            margin-right: 15px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }

        .header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #059669;
            font-size: 1.8rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #10b981, #34d399);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 15px;
        }

        .stat-card.reservations .icon {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .stat-card.patients .icon {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
        }

        .stat-card.doctors .icon {
            background: linear-gradient(135deg, #8b5cf6, #a78bfa);
        }

        .stat-card.revenue .icon {
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        .stat-card h3 {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .stat-card p {
            color: #6b7280;
            font-size: 0.9rem;
        }

        /* Content Sections */
        .content-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(16, 185, 129, 0.1);
        }

        .section-title {
            color: #059669;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: rgba(16, 185, 129, 0.05);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-confirmed {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 5px;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .quick-action {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1));
            border: 2px solid rgba(16, 185, 129, 0.2);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-action:hover {
            transform: translateY(-3px);
            border-color: #10b981;
        }

        .quick-action i {
            font-size: 2rem;
            color: #10b981;
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }

        /* Chart Container */
        .chart-container {
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1));
            border-radius: 10px;
            color: #059669;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-hospital-symbol fa-2x" style="margin-bottom: 10px;"></i>
                <h2>Klinik Sehat</h2>
                <p>Admin Panel</p>
            </div>
            <nav class="sidebar-menu">
                <a href="#" class="menu-item active" onclick="showSection('dashboard')">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="#" class="menu-item" onclick="showSection('reservations')">
                    <i class="fas fa-calendar-check"></i>
                    Reservasi
                </a>
                <a href="#" class="menu-item" onclick="showSection('patients')">
                    <i class="fas fa-users"></i>
                    Data Pasien
                </a>
                <a href="#" class="menu-item" onclick="showSection('doctors')">
                    <i class="fas fa-user-md"></i>
                    Data Dokter
                </a>
                <a href="#" class="menu-item" onclick="showSection('schedule')">
                    <i class="fas fa-clock"></i>
                    Jadwal Praktik
                </a>
                <a href="#" class="menu-item" onclick="showSection('services')">
                    <i class="fas fa-stethoscope"></i>
                    Layanan/Poli
                </a>
                <a href="#" class="menu-item" onclick="showSection('reports')">
                    <i class="fas fa-chart-bar"></i>
                    Laporan
                </a>
                <a href="#" class="menu-item" onclick="showSection('settings')">
                    <i class="fas fa-cog"></i>
                    Pengaturan
                </a>
                <a href="#" class="menu-item" style="margin-top: 20px; color: #ef4444;">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <h1 id="page-title">Dashboard</h1>
                <div class="user-info">
                    <span>Selamat datang, <strong>Dr. Admin</strong></span>
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>

            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card reservations">
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3>127</h3>
                        <p>Reservasi Hari Ini</p>
                    </div>
                    <div class="stat-card patients">
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>1,245</h3>
                        <p>Total Pasien</p>
                    </div>
                    <div class="stat-card doctors">
                        <div class="icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h3>12</h3>
                        <p>Dokter Aktif</p>
                    </div>
                    <div class="stat-card revenue">
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>Rp 15.2M</h3>
                        <p>Pendapatan Bulan Ini</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Aksi Cepat</h2>
                    </div>
                    <div class="quick-actions">
                        <div class="quick-action" onclick="showSection('reservations')">
                            <i class="fas fa-plus-circle"></i>
                            <h4>Tambah Reservasi</h4>
                            <p>Buat reservasi baru</p>
                        </div>
                        <div class="quick-action" onclick="showSection('patients')">
                            <i class="fas fa-user-plus"></i>
                            <h4>Daftar Pasien</h4>
                            <p>Tambah pasien baru</p>
                        </div>
                        <div class="quick-action" onclick="showSection('schedule')">
                            <i class="fas fa-calendar-plus"></i>
                            <h4>Atur Jadwal</h4>
                            <p>Kelola jadwal dokter</p>
                        </div>
                        <div class="quick-action" onclick="showSection('reports')">
                            <i class="fas fa-file-export"></i>
                            <h4>Export Laporan</h4>
                            <p>Unduh laporan data</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Reservations -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Reservasi Terbaru</h2>
                        <a href="#" class="btn btn-primary" onclick="showSection('reservations')">
                            <i class="fas fa-eye"></i>
                            Lihat Semua
                        </a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter</th>
                                    <th>Poli</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>KS001234</strong></td>
                                    <td>Ahmad Rizki</td>
                                    <td>Dr. Sarah</td>
                                    <td>Umum</td>
                                    <td>30 Jul 2025</td>
                                    <td><span class="status-badge status-confirmed">Terkonfirmasi</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-success">Hadir</button>
                                            <button class="btn btn-sm btn-warning">Edit</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>KS001235</strong></td>
                                    <td>Siti Aminah</td>
                                    <td>Dr. Budi</td>
                                    <td>Gigi</td>
                                    <td>30 Jul 2025</td>
                                    <td><span class="status-badge status-pending">Menunggu</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-success">Konfirmasi</button>
                                            <button class="btn btn-sm btn-danger">Batal</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>KS001236</strong></td>
                                    <td>Bayu Pratama</td>
                                    <td>Dr. Lisa</td>
                                    <td>Anak</td>
                                    <td>31 Jul 2025</td>
                                    <td><span class="status-badge status-confirmed">Terkonfirmasi</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-success">Hadir</button>
                                            <button class="btn btn-sm btn-warning">Edit</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Reservations Section -->
            <div id="reservations-section" class="section" style="display: none;">
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Manajemen Reservasi</h2>
                        <button class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Tambah Reservasi
                        </button>
                    </div>
                    
                    <!-- Filter Section -->
                    <div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
                        <select class="btn" style="background: white; border: 2px solid #10b981;">
                            <option>Semua Status</option>
                            <option>Terkonfirmasi</option>
                            <option>Menunggu</option>
                            <option>Dibatalkan</option>
                        </select>
                        <select class="btn" style="background: white; border: 2px solid #10b981;">
                            <option>Semua Poli</option>
                            <option>Umum</option>
                            <option>Gigi</option>
                            <option>Anak</option>
                            <option>THT</option>
                        </select>
                        <input type="date" class="btn" style="background: white; border: 2px solid #10b981;">
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Nama Pasien</th>
                                    <th>No. HP</th>
                                    <th>Dokter</th>
                                    <th>Poli</th>
                                    <th>Tanggal & Jam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>KS001234</strong></td>
                                    <td>Ahmad Rizki Pratama</td>
                                    <td>0812-3456-7890</td>
                                    <td>Dr. Sarah Wijaya</td>
                                    <td>Umum</td>
                                    <td>30 Jul 2025, 09:00</td>
                                    <td><span class="status-badge status-confirmed">Terkonfirmasi</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-success" title="Tandai Hadir">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" title="Batalkan">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- More reservation rows would go here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Other sections would be implemented similarly -->
            <div id="patients-section" class="section" style="display: none;">
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Data Pasien</h2>
                        <button class="btn btn-primary">
                            <i class="fas fa-user-plus"></i>
                            Tambah Pasien
                        </button>
                    </div>
                    <div class="chart-container">
                        <i class="fas fa-users fa-3x" style="margin-right: 20px;"></i>
                        <div>
                            <h3>Manajemen Data Pasien</h3>
                            <p>Kelola informasi pasien, rekam medis, dan riwayat kunjungan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add more sections as needed -->
        </div>
    </div>

    <script>
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.style.display = 'none';
            });

            // Show selected section
            document.getElementById(sectionName + '-section').style.display = 'block';

            // Update active menu item
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });

            // Add active class to clicked menu item
            event.target.classList.add('active');

            // Update page title
            const titles = {
                'dashboard': 'Dashboard',
                'reservations': 'Manajemen Reservasi',
                'patients': 'Data Pasien',
                'doctors': 'Data Dokter',
                'schedule': 'Jadwal Praktik',
                'services': 'Layanan & Poliklinik',
                'reports': 'Laporan & Statistik',
                'settings': 'Pengaturan Sistem'
            };

            document.getElementById('page-title').textContent = titles[sectionName] || 'Dashboard';
        }

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stats cards on load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>