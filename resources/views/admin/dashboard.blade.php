@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Selamat datang di sistem manajemen klinik')

@section('content')
 <!-- Dashboard Section -->

                <div id="dashboard-section" class="section">
                    <!-- Stats Cards -->
                    <div class="stats-row row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon reservations">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="stat-number">{{ $totalreservations }}</div>
                                <div class="stat-label">Reservasi Hari Ini</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon patients">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-number">{{ $totalpatients }}</div>
                                <div class="stat-label">Total Pasien</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon doctors">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="stat-number">{{ $totaldoctors }}</div>
                                <div class="stat-label">Dokter Aktif</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-icon revenue">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div style="font-size: 25px;" class="stat-number">Rp.{{number_format($totalpendapatan, 0, ',', '.')}}</div>
                                <div class="stat-label">Pendapatan Bulan Ini</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="action-buttons">
                                <a href="#" class="quick-action-card" onclick="showSection('reservations')">
                                    <div class="quick-action-icon">
                                        <i class="fas fa-plus-circle"></i>
                                    </div>
                                    <div class="quick-action-title">Tambah Reservasi</div>
                                    <div class="quick-action-desc">Buat reservasi pasien baru</div>
                                </a>
                                <a href="#" class="quick-action-card" onclick="showSection('patients')">
                                    <div class="quick-action-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="quick-action-title">Daftar Pasien</div>
                                    <div class="quick-action-desc">Tambah data pasien baru</div>
                                </a>
                                <a href="#" class="quick-action-card" onclick="showSection('schedule')">
                                    <div class="quick-action-icon">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <div class="quick-action-title">Atur Jadwal</div>
                                    <div class="quick-action-desc">Kelola jadwal dokter</div>
                                </a>
                                <a href="#" class="quick-action-card" onclick="showSection('reports')">
                                    <div class="quick-action-icon">
                                        <i class="fas fa-file-export"></i>
                                    </div>
                                    <div class="quick-action-title">Export Laporan</div>
                                    <div class="quick-action-desc">Unduh laporan data</div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reservations -->
                    
                @endsection