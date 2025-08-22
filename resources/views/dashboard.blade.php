@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Klinik SehatBersama</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .sidebar-header h2 {
            color: #667eea;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .sidebar-header p {
            color: #666;
            font-size: 0.9rem;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: block;
            padding: 1rem 1.5rem;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(102, 126, 234, 0.1);
            border-left-color: #667eea;
            color: #667eea;
        }

        .menu-item i {
            width: 20px;
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            color: #333;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Content Sections */
        .content-section {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .stat-card.reservations i { color: #28a745; }
        .stat-card.patients i { color: #17a2b8; }
        .stat-card.doctors i { color: #ffc107; }
        .stat-card.revenue i { color: #dc3545; }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        /* Tables */
        .data-table {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .table-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            margin: 0;
        }

        .table-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-box {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            placeholder-color: rgba(255, 255, 255, 0.7);
        }

        .search-box::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-sm {
            padding: 0.25rem 0.75rem;
            font-size: 0.85rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status-confirmed {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        /* Forms */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            margin: 2% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        .modal-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body {
            padding: 2rem;
        }

        .close {
            font-size: 1.5rem;
            cursor: pointer;
            color: white;
            background: none;
            border: none;
        }

        .close:hover {
            opacity: 0.7;
        }

        /* Charts Container */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .chart-card h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .top-bar {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.4rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .table-controls {
                flex-direction: column;
                gap: 0.5rem;
            }

            .search-box {
                width: 100%;
            }
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
            color: #667eea;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-heart-pulse"></i> Admin Panel</h2>
                <p>Klinik SehatBersama</p>
            </div>
            <nav class="sidebar-menu">
                <a href="#" onclick="showSection('dashboard')" class="menu-item active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="#" onclick="showSection('reservations')" class="menu-item">
                    <i class="fas fa-calendar-alt"></i> Kelola Reservasi
                </a>
                <a href="#" onclick="showSection('patients')" class="menu-item">
                    <i class="fas fa-users"></i> Data Pasien
                </a>
                <a href="#" onclick="showSection('doctors')" class="menu-item">
                    <i class="fas fa-user-md"></i> Kelola Dokter
                </a>
                <a href="#" onclick="showSection('schedule')" class="menu-item">
                    <i class="fas fa-clock"></i> Jadwal Dokter
                </a>
                <a href="#" onclick="showSection('reports')" class="menu-item">
                    <i class="fas fa-chart-bar"></i> Laporan
                </a>
                <a href="#" onclick="showSection('settings')" class="menu-item">
                    <i class="fas fa-cog"></i> Pengaturan
                </a>
                <a href="#" onclick="logout()" class="menu-item" style="margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <h1 class="page-title" id="pageTitle">Dashboard</h1>
                <div class="admin-info">
                    <span>Selamat datang, <strong>Admin</strong></span>
                    <div class="admin-avatar">A</div>
                </div>
            </div>

            <!-- Dashboard Section -->
            <div id="dashboard" class="content-section active">
                <div class="stats-grid">
                    <div class="stat-card reservations">
                        <i class="fas fa-calendar-check"></i>
                        <div class="stat-number" id="totalReservations">156</div>
                        <div class="stat-label">Total Reservasi Bulan Ini</div>
                    </div>
                    <div class="stat-card patients">
                        <i class="fas fa-users"></i>
                        <div class="stat-number" id="totalPatients">423</div>
                        <div class="stat-label">Total Pasien Terdaftar</div>
                    </div>
                    <div class="stat-card doctors">
                        <i class="fas fa-user-md"></i>
                        <div class="stat-number" id="totalDoctors">6</div>
                        <div class="stat-label">Dokter Aktif</div>
                    </div>
                    <div class="stat-card revenue">
                        <i class="fas fa-money-bill-wave"></i>
                        <div class="stat-number">Rp 45.2M</div>
                        <div class="stat-label">Pendapatan Bulan Ini</div>
                    </div>
                </div>

                <div class="charts-container">
                    <div class="chart-card">
                        <h3>Reservasi per Hari (7 Hari Terakhir)</h3>
                        <canvas id="reservationChart" width="400" height="200"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Distribusi Poli</h3>
                        <canvas id="poliChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3>Reservasi Terbaru</h3>
                        <a href="#" onclick="showSection('reservations')" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Lihat Semua
                        </a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recentReservations">
                            <tr>
                                <td>RSV-240728-001</td>
                                <td>John Doe</td>
                                <td>dr. Rina Sari, Sp.PD</td>
                                <td>30 Jul 2024, 09:00</td>
                                <td><span class="status-badge status-confirmed">Dikonfirmasi</span></td>
                            </tr>
                            <tr>
                                <td>RSV-240728-002</td>
                                <td>Jane Smith</td>
                                <td>dr. Maya Putri, Sp.KG</td>
                                <td>30 Jul 2024, 14:00</td>
                                <td><span class="status-badge status-pending">Menunggu</span></td>
                            </tr>
                            <tr>
                                <td>RSV-240728-003</td>
                                <td>Bob Johnson</td>
                                <td>dr. Ahmad Wijaya, Sp.A</td>
                                <td>31 Jul 2024, 10:00</td>
                                <td><span class="status-badge status-confirmed">Dikonfirmasi</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Reservations Section -->
            <div id="reservations" class="content-section">
                <div class="data-table">
                    <div class="table-header">
                        <h3>Kelola Reservasi</h3>
                        <div class="table-controls">
                            <input type="text" placeholder="Cari reservasi..." class="search-box" id="reservationSearch">
                            <select class="form-control" id="statusFilter" style="background: rgba(255,255,255,0.2); border: none; color: white; border-radius: 25px; padding: 0.5rem 1rem;">
                                <option value="">Semua Status</option>
                                <option value="confirmed">Dikonfirmasi</option>
                                <option value="pending">Menunggu</option>
                                <option value="cancelled">Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Nama Pasien</th>
                                    <th>No. HP</th>
                                    <th>Poli</th>
                                    <th>Dokter</th>
                                    <th>Tanggal & Jam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reservationsList">
                                <tr>
                                    <td>RSV-240728-001</td>
                                    <td>John Doe</td>
                                    <td>08123456789</td>
                                    <td>Poli Umum</td>
                                    <td>dr. Rina Sari, Sp.PD</td>
                                    <td>30 Jul 2024, 09:00</td>
                                    <td><span class="status-badge status-confirmed">Dikonfirmasi</span></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editReservation('RSV-240728-001')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="cancelReservation('RSV-240728-001')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Patients Section -->
            <div id="patients" class="content-section">
                <div class="data-table">
                    <div class="table-header">
                        <h3>Data Pasien</h3>
                        <div class="table-controls">
                            <input type="text" placeholder="Cari pasien..." class="search-box" id="patientSearch">
                            <button class="btn btn-primary" onclick="addPatient()">
                                <i class="fas fa-plus"></i> Tambah Pasien
                            </button>
                        </div>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>No. RM</th>
                                    <th>Nama Lengkap</th>
                                    <th>No. HP</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Total Kunjungan</th>
                                    <th>Terakhir Berkunjung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="patientsList">
                                <tr>
                                    <td>RM-001</td>
                                    <td>John Doe</td>
                                    <td>08123456789</td>
                                    <td>15 Jan 1985</td>
                                    <td>5</td>
                                    <td>30 Jul 2024</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editPatient('RM-001')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-success btn-sm" onclick="viewHistory('RM-001')">
                                            <i class="fas fa-history"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Doctors Section -->
            <div id="doctors" class="content-section">
                <div class="data-table">
                    <div class="table-header">
                        <h3>Kelola Dokter</h3>
                        <button class="btn btn-primary" onclick="addDoctor()">
                            <i class="fas fa-plus"></i> Tambah Dokter
                        </button>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Dokter</th>
                                    <th>Spesialisasi</th>
                                    <th>Poli</th>
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="doctorsList">
                                <tr>
                                    <td>dr. Rina Sari, Sp.PD</td>
                                    <td>Spesialis Penyakit Dalam</td>
                                    <td>Poli Umum</td>
                                    <td>08111222333</td>
                                    <td>rina.sari@klinik.com</td>
                                    <td><span class="status-badge status-confirmed">Aktif</span></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editDoctor('dr-rina')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-success btn-sm" onclick="manageSchedule('dr-rina')">
                                            <i class="fas fa-calendar"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Schedule Section -->
            <div id="schedule" class="content-section">
                <div class="form-container">
                    <h3>Kelola Jadwal Dokter</h3>
                    <form id="scheduleForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="scheduleDoctorId">Pilih Dokter</label>
                                <select id="scheduleDoctorId" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <option value="dr-rina">dr. Rina Sari, Sp.PD</option>
                                    <option value="dr-maya">dr. Maya Putri, Sp.KG</option>
                                    <option value="dr-ahmad">dr. Ahmad Wijaya, Sp.A</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="scheduleDay">Hari</label>
                                <select id="scheduleDay" required>
                                    <option value="">-- Pilih Hari --</option>
                                    <option value="monday">Senin</option>
                                    <option value="tuesday">Selasa</option>
                                    <option value="wednesday">Rabu</option>
                                    <option value="thursday">Kamis</option>
                                    <option value="friday">Jumat</option>
                                    <option value="saturday">Sabtu</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="scheduleStartTime">Jam Mulai</label>
                                <input type="time" id="scheduleStartTime" required>
                            </div>
                            <div class="form-group">
                                <label for="scheduleEndTime">Jam Selesai</label>
                                <input type="time" id="scheduleEndTime" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Jadwal
                        </button>
                    </form>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3>Jadwal Dokter Aktif</h3>
                    </div>
                    <div style="overflow-x: auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Dokter</th>
                                    <th>Hari</th>
                                    <th>Jam Praktik</th>
                                    <th>Poli</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleList">
                                <tr>
                                    <td>dr. Rina Sari, Sp.PD</td>
                                    <td>Senin</td>
                                    <td>08:00 - 12:00</td>
                                    <td>Poli Umum</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editSchedule('schedule-1')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteSchedule('schedule-1')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Reports Section -->
            <div id="reports" class="content-section">
                <div class="form-container">
                    <h3>Generate Laporan</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="reportType">Jenis Laporan</label>
                            <select id="reportType">
                                <option value="daily">Laporan Harian</option>
                                <option value="monthly">Laporan Bulanan</option>
                                <option value="yearly">Laporan Tahunan</option>
                                <option value="doctor">Laporan per Dokter</option>
                                <option value="poli">Laporan per Poli</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reportDate">Tanggal</label>
                            <input type="date" id="reportDate">
                        </div>
                        <div class="form-group" style="display: flex; align-items: end;">
                            <button class="btn btn-success" onclick="generateReport()">
                                <i class="fas fa-file-download"></i> Generate Laporan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-calendar-day" style="color: #28a745;"></i>
                        <div class="stat-number">28</div>
                        <div class="stat-label">Reservasi Hari Ini</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-check" style="color: #17a2b8;"></i>
                        <div class="stat-number">25</div>
                        <div class="stat-label">Pasien Datang</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-user-times" style="color: #ffc107;"></i>
                        <div class="stat-number">3</div>
                        <div class="stat-label">Tidak Hadir</div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-money-bill" style="color: #dc3545;"></i>
                        <div class="stat-number">Rp 2.5M</div>
                        <div class="stat-label">Pendapatan Hari Ini</div>
                    </div>
                </div>

                <div class="charts-container">
                    <div class="chart-card">
                        <h3>Tren Reservasi Bulanan</h3>
                        <canvas id="monthlyTrendChart" width="400" height="200"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Tingkat Kehadiran</h3>
                        <canvas id="attendanceChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings" class="content-section">
                <div class="form-container">
                    <h3>Pengaturan Klinik</h3>
                    <form id="settingsForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="clinicName">Nama Klinik</label>
                                <input type="text" id="clinicName" value="Klinik SehatBersama">
                            </div>
                            <div class="form-group">
                                <label for="clinicPhone">Nomor Telepon</label>
                                <input type="tel" id="clinicPhone" value="(021) 8888-9999">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="clinicAddress">Alamat</label>
                            <textarea id="clinicAddress" rows="3">Jl. Sehat Sejahtera No. 123, Jakarta</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="operatingHoursStart">Jam Buka</label>
                                <input type="time" id="operatingHoursStart" value="08:00">
                            </div>
                            <div class="form-group">
                                <label for="operatingHoursEnd">Jam Tutup</label>
                                <input type="time" id="operatingHoursEnd" value="20:00">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="whatsappNumber">Nomor WhatsApp</label>
                            <input type="tel" id="whatsappNumber" value="628888999999">
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>

                <div class="form-container">
                    <h3>Pengaturan Notifikasi</h3>
                    <form id="notificationForm">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="emailNotifications" checked>
                                Notifikasi Email
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="smsNotifications" checked>
                                Notifikasi SMS
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="whatsappNotifications" checked>
                                Notifikasi WhatsApp
                            </label>
                        </div>
                        <div class="form-group">
                            <label for="reminderTime">Waktu Pengingat (jam sebelum jadwal)</label>
                            <select id="reminderTime">
                                <option value="1">1 Jam</option>
                                <option value="2" selected>2 Jam</option>
                                <option value="4">4 Jam</option>
                                <option value="24">24 Jam</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Doctor -->
    <div id="doctorModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="doctorModalTitle">Tambah Dokter</h3>
                <button class="close" onclick="closeDoctorModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="doctorForm">
                    <div class="form-group">
                        <label for="doctorName">Nama Dokter</label>
                        <input type="text" id="doctorName" required placeholder="dr. Nama Dokter, Sp.XX">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="doctorSpecialty">Spesialisasi</label>
                            <input type="text" id="doctorSpecialty" required placeholder="Spesialis...">
                        </div>
                        <div class="form-group">
                            <label for="doctorPoli">Poli</label>
                            <select id="doctorPoli" required>
                                <option value="">-- Pilih Poli --</option>
                                <option value="umum">Poli Umum</option>
                                <option value="gigi">Poli Gigi</option>
                                <option value="anak">Poli Anak</option>
                                <option value="jantung">Poli Jantung</option>
                                <option value="mata">Poli Mata</option>
                                <option value="kandungan">Poli Kandungan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="doctorPhone">Nomor HP</label>
                            <input type="tel" id="doctorPhone" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="doctorEmail">Email</label>
                            <input type="email" id="doctorEmail" required placeholder="doctor@klinik.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="doctorLicense">Nomor STR</label>
                        <input type="text" id="doctorLicense" required placeholder="Nomor Surat Tanda Registrasi">
                    </div>
                    <div class="form-group" style="text-align: right;">
                        <button type="button" class="btn btn-secondary" onclick="closeDoctorModal()">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit Patient -->
    <div id="patientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="patientModalTitle">Tambah Pasien</h3>
                <button class="close" onclick="closePatientModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="patientForm">
                    <div class="form-group">
                        <label for="patientName">Nama Lengkap</label>
                        <input type="text" id="patientName" required placeholder="Nama lengkap pasien">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patientPhone">Nomor HP</label>
                            <input type="tel" id="patientPhone" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="patientBirthDate">Tanggal Lahir</label>
                            <input type="date" id="patientBirthDate" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patientGender">Jenis Kelamin</label>
                            <select id="patientGender" required>
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="patientBloodType">Golongan Darah</label>
                            <select id="patientBloodType">
                                <option value="">-- Pilih --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="patientAddress">Alamat</label>
                        <textarea id="patientAddress" rows="3" placeholder="Alamat lengkap pasien"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="patientNotes">Catatan Medis</label>
                        <textarea id="patientNotes" rows="3" placeholder="Riwayat penyakit, alergi, dll."></textarea>
                    </div>
                    <div class="form-group" style="text-align: right;">
                        <button type="button" class="btn btn-secondary" onclick="closePatientModal()">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentSection = 'dashboard';
        
        // Sample data - In real app, this would come from database
        let reservationsData = [
            {
                id: 'RSV-240728-001',
                patientName: 'John Doe',
                phone: '08123456789',
                poli: 'Poli Umum',
                doctor: 'dr. Rina Sari, Sp.PD',
                date: '2024-07-30',
                time: '09:00',
                status: 'confirmed',
                complaint: 'Demam dan batuk'
            },
            {
                id: 'RSV-240728-002',
                patientName: 'Jane Smith',
                phone: '08234567890',
                poli: 'Poli Gigi',
                doctor: 'dr. Maya Putri, Sp.KG',
                date: '2024-07-30',
                time: '14:00',
                status: 'pending',
                complaint: 'Sakit gigi'
            },
            {
                id: 'RSV-240728-003',
                patientName: 'Bob Johnson',
                phone: '08345678901',
                poli: 'Poli Anak',
                doctor: 'dr. Ahmad Wijaya, Sp.A',
                date: '2024-07-31',
                time: '10:00',
                status: 'confirmed',
                complaint: 'Imunisasi rutin'
            }
        ];

        let patientsData = [
            {
                id: 'RM-001',
                name: 'John Doe',
                phone: '08123456789',
                birthDate: '1985-01-15',
                visits: 5,
                lastVisit: '2024-07-30'
            },
            {
                id: 'RM-002',
                name: 'Jane Smith',
                phone: '08234567890',
                birthDate: '1990-05-20',
                visits: 3,
                lastVisit: '2024-07-28'
            }
        ];

        let doctorsData = [
            {
                id: 'dr-rina',
                name: 'dr. Rina Sari, Sp.PD',
                specialty: 'Spesialis Penyakit Dalam',
                poli: 'Poli Umum',
                phone: '08111222333',
                email: 'rina.sari@klinik.com',
                status: 'active'
            },
            {
                id: 'dr-maya',
                name: 'dr. Maya Putri, Sp.KG',
                specialty: 'Spesialis Kedokteran Gigi',
                poli: 'Poli Gigi',
                phone: '08111222334',
                email: 'maya.putri@klinik.com',
                status: 'active'
            }
        ];

        // Navigation functions
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update menu active state
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Update page title
            const titles = {
                'dashboard': 'Dashboard',
                'reservations': 'Kelola Reservasi',
                'patients': 'Data Pasien',
                'doctors': 'Kelola Dokter',
                'schedule': 'Jadwal Dokter',
                'reports': 'Laporan',
                'settings': 'Pengaturan'
            };
            document.getElementById('pageTitle').textContent = titles[sectionId];
            currentSection = sectionId;

            // Load section specific data
            if (sectionId === 'reservations') {
                loadReservations();
            } else if (sectionId === 'patients') {
                loadPatients();
            } else if (sectionId === 'doctors') {
                loadDoctors();
            }

            // Close sidebar on mobile
            if (window.innerWidth <= 768) {
                document.getElementById('sidebar').classList.remove('active');
            }
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Reservation functions
        function loadReservations() {
            const tbody = document.getElementById('reservationsList');
            tbody.innerHTML = '';
            
            reservationsData.forEach(reservation => {
                const statusClass = `status-${reservation.status}`;
                const statusText = {
                    'confirmed': 'Dikonfirmasi',
                    'pending': 'Menunggu',
                    'cancelled': 'Dibatalkan'
                }[reservation.status];

                const row = `
                    <tr>
                        <td>${reservation.id}</td>
                        <td>${reservation.patientName}</td>
                        <td>${reservation.phone}</td>
                        <td>${reservation.poli}</td>
                        <td>${reservation.doctor}</td>
                        <td>${formatDate(reservation.date)}, ${reservation.time}</td>
                        <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editReservation('${reservation.id}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="cancelReservation('${reservation.id}')">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function editReservation(id) {
            const reservation = reservationsData.find(r => r.id === id);
            if (reservation) {
                alert(`Edit reservasi: ${reservation.patientName}\nFitur ini akan dikembangkan lebih lanjut.`);
            }
        }

        function cancelReservation(id) {
            if (confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')) {
                const index = reservationsData.findIndex(r => r.id === id);
                if (index !== -1) {
                    reservationsData[index].status = 'cancelled';
                    loadReservations();
                    alert('Reservasi berhasil dibatalkan');
                }
            }
        }

        // Patient functions
        function loadPatients() {
            const tbody = document.getElementById('patientsList');
            tbody.innerHTML = '';
            
            patientsData.forEach(patient => {
                const row = `
                    <tr>
                        <td>${patient.id}</td>
                        <td>${patient.name}</td>
                        <td>${patient.phone}</td>
                        <td>${formatDate(patient.birthDate)}</td>
                        <td>${patient.visits}</td>
                        <td>${formatDate(patient.lastVisit)}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editPatient('${patient.id}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-success btn-sm" onclick="viewHistory('${patient.id}')">
                                <i class="fas fa-history"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function addPatient() {
            document.getElementById('patientModalTitle').textContent = 'Tambah Pasien';
            document.getElementById('patientForm').reset();
            document.getElementById('patientModal').style.display = 'block';
        }

        function editPatient(id) {
            const patient = patientsData.find(p => p.id === id);
            if (patient) {
                document.getElementById('patientModalTitle').textContent = 'Edit Pasien';
                document.getElementById('patientName').value = patient.name;
                document.getElementById('patientPhone').value = patient.phone;
                document.getElementById('patientBirthDate').value = patient.birthDate;
                document.getElementById('patientModal').style.display = 'block';
            }
        }

        function closePatientModal() {
            document.getElementById('patientModal').style.display = 'none';
        }

        function viewHistory(id) {
            const patient = patientsData.find(p => p.id === id);
            if (patient) {
                alert(`Riwayat kunjungan: ${patient.name}\nTotal kunjungan: ${patient.visits}\nFitur ini akan dikembangkan lebih lanjut.`);
            }
        }

        // Doctor functions
        function loadDoctors() {
            const tbody = document.getElementById('doctorsList');
            tbody.innerHTML = '';
            
            doctorsData.forEach(doctor => {
                const statusClass = doctor.status === 'active' ? 'status-confirmed' : 'status-cancelled';
                const statusText = doctor.status === 'active' ? 'Aktif' : 'Tidak Aktif';

                const row = `
                    <tr>
                        <td>${doctor.name}</td>
                        <td>${doctor.specialty}</td>
                        <td>${doctor.poli}</td>
                        <td>${doctor.phone}</td>
                        <td>${doctor.email}</td>
                        <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="editDoctor('${doctor.id}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-success btn-sm" onclick="manageSchedule('${doctor.id}')">
                                <i class="fas fa-calendar"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function addDoctor() {
            document.getElementById('doctorModalTitle').textContent = 'Tambah Dokter';
            document.getElementById('doctorForm').reset();
            document.getElementById('doctorModal').style.display = 'block';
        }

        function editDoctor(id) {
            const doctor = doctorsData.find(d => d.id === id);
            if (doctor) {
                document.getElementById('doctorModalTitle').textContent = 'Edit Dokter';
                document.getElementById('doctorName').value = doctor.name;
                document.getElementById('doctorSpecialty').value = doctor.specialty;
                document.getElementById('doctorPoli').value = doctor.poli.toLowerCase().replace('poli ', '');
                document.getElementById('doctorPhone').value = doctor.phone;
                document.getElementById('doctorEmail').value = doctor.email;
                document.getElementById('doctorModal').style.display = 'block';
            }
        }

        function closeDoctorModal() {
            document.getElementById('doctorModal').style.display = 'none';
        }

        function manageSchedule(id) {
            const doctor = doctorsData.find(d => d.id === id);
            if (doctor) {
                alert(`Kelola jadwal: ${doctor.name}\nFitur ini akan dikembangkan lebih lanjut.`);
            }
        }

        // Schedule functions
        function editSchedule(id) {
            alert('Edit jadwal - Fitur ini akan dikembangkan lebih lanjut.');
        }

        function deleteSchedule(id) {
            if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
                alert('Jadwal berhasil dihapus');
                // Implement delete logic here
            }
        }

        // Report functions
        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const reportDate = document.getElementById('reportDate').value;
            
            alert(`Generating ${reportType} report for ${reportDate || 'current period'}...\nFitur ini akan dikembangkan lebih lanjut.`);
        }

        // Utility functions
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
        }

        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                alert('Logout berhasil');
                // Redirect to login page
                // window.location.href = '/login';
            }
        }

        // Search functions
        document.getElementById('reservationSearch')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#reservationsList tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        document.getElementById('patientSearch')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#patientsList tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Status filter
        document.getElementById('statusFilter')?.addEventListener('change', function(e) {
            const status = e.target.value;
            const rows = document.querySelectorAll('#reservationsList tr');
            
            rows.forEach(row => {
                if (!status) {
                    row.style.display = '';
                } else {
                    const statusBadge = row.querySelector('.status-badge');
                    const hasStatus = statusBadge && statusBadge.classList.contains(`status-${status}`);
                    row.style.display = hasStatus ? '' : 'none';
                }
            });
        });

        // Form submissions
        document.getElementById('doctorForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Data dokter berhasil disimpan!');
            closeDoctorModal();
            loadDoctors();
        });

        document.getElementById('patientForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Data pasien berhasil disimpan!');
            closePatientModal();
            loadPatients();
        });

        document.getElementById('scheduleForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Jadwal dokter berhasil disimpan!');
            this.reset();
        });

        document.getElementById('settingsForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Pengaturan berhasil disimpan!');
        });

        document.getElementById('notificationForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Pengaturan notifikasi berhasil disimpan!');
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = ['doctorModal', 'patientModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Load initial data
            loadReservations();
            loadPatients();
            loadDoctors();
            
            // Create simple charts (you can replace with Chart.js later)
            createSimpleCharts();
        });

        // Simple chart creation (placeholder)
        function createSimpleCharts() {
            // This is a placeholder for chart creation
            // In a real application, you would use Chart.js or similar library
            console.log('Charts would be created here with actual data');
        }

        // Responsive handling
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('active');
            }
        });
    </script>
</body>
</html>
@endsection