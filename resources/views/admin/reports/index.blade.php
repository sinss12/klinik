@extends('layouts.admin')

@section('title', 'Laporan & Statistik')
@section('subtitle', 'Lihat laporan dan statistik klinik')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Laporan & Statistik</h4>
        <div>
            <button class="btn btn-success me-2">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
            <button class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Periode</label>
                    <select class="form-control">
                        <option>Bulan Ini</option>
                        <option>3 Bulan Terakhir</option>
                        <option>6 Bulan Terakhir</option>
                        <option>1 Tahun Terakhir</option>
                        <option>Custom</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" value="2025-07-01">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" class="form-control" value="2025-07-30">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Generate Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="text-center p-3 bg-light rounded shadow-sm">
                <h4 class="text-primary">3,456</h4>
                <p class="mb-0">Total Reservasi</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3 bg-light rounded shadow-sm">
                <h4 class="text-success">2,987</h4>
                <p class="mb-0">Pasien Hadir</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3 bg-light rounded shadow-sm">
                <h4 class="text-warning">345</h4>
                <p class="mb-0">Pasien Batal</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="text-center p-3 bg-light rounded shadow-sm">
                <h4 class="text-info">124</h4>
                <p class="mb-0">Tidak Hadir</p>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="card-title mb-0">Grafik Kunjungan Harian</h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center" style="height: 300px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1)); border-radius: 10px;">
                    <div class="text-center">
                        <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                        <h5>Grafik Kunjungan</h5>
                        <p class="text-muted">Menampilkan tren kunjungan pasien per hari</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="card-title mb-0">Distribusi Poliklinik</h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center" style="height: 300px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.1)); border-radius: 10px;">
                    <div class="text-center">
                        <i class="fas fa-chart-pie fa-3x text-success mb-3"></i>
                        <h5>Pie Chart Poliklinik</h5>
                        <p class="text-muted">Distribusi kunjungan per poliklinik</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h6 class="card-title mb-0">Laporan Detail Kunjungan</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Poliklinik</th>
                            <th>Dokter</th>
                            <th>Total Reservasi</th>
                            <th>Hadir</th>
                            <th>Batal</th>
                            <th>Tidak Hadir</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>30 Jul 2025</td>
                            <td>Umum</td>
                            <td>Dr. Sarah Wijaya</td>
                            <td>15</td>
                            <td>13</td>
                            <td>1</td>
                            <td>1</td>
                            <td>Rp 650,000</td>
                        </tr>
                        <tr>
                            <td>30 Jul 2025</td>
                            <td>Gigi</td>
                            <td>Dr. Budi Santoso</td>
                            <td>12</td>
                            <td>10</td>
                            <td>2</td>
                            <td>0</td>
                            <td>Rp 750,000</td>
                        </tr>
                        <tr>
                            <td>30 Jul 2025</td>
                            <td>Anak</td>
                            <td>Dr. Lisa Handayani</td>
                            <td>8</td>
                            <td>7</td>
                            <td>0</td>
                            <td>1</td>
                            <td>Rp 420,000</td>
                        </tr>
                        <tr>
                            <td>29 Jul 2025</td>
                            <td>THT</td>
                            <td>Dr. Rahman Hakim</td>
                            <td>6</td>
                            <td>5</td>
                            <td>1</td>
                            <td>0</td>
                            <td>Rp 400,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
