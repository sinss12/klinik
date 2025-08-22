                @extends('layouts.admin')
                <!-- Reservations Section -->
                 @section('content')
                <div id="reservations-section" class="section" style="display: none;">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Manajemen Reservasi</h5>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                                <i class="fas fa-plus"></i>
                                Tambah Reservasi
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Filter Section -->
                            <div class="filter-section">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-control">
                                            <option>Semua Status</option>
                                            <option>Terkonfirmasi</option>
                                            <option>Menunggu</option>
                                            <option>Dibatalkan</option>
                                            <option>Selesai</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Poliklinik</label>
                                        <select class="form-control">
                                            <option>Semua Poli</option>
                                            <option>Umum</option>
                                            <option>Gigi</option>
                                            <option>Anak</option>
                                            <option>THT</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal</label>
                                        <input type="date" class="form-control" value="2025-07-30">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Cari</label>
                                        <input type="text" class="form-control" placeholder="Nama pasien atau kode...">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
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
                                            <td><span class="badge badge-success">Terkonfirmasi</span></td>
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
                                        <tr>
                                            <td><strong>KS001235</strong></td>
                                            <td>Siti Aminah</td>
                                            <td>0813-9876-5432</td>
                                            <td>Dr. Budi Santoso</td>
                                            <td>Gigi</td>
                                            <td>30 Jul 2025, 10:30</td>
                                            <td><span class="badge badge-warning">Menunggu</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-success" title="Konfirmasi">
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
                                        <tr>
                                            <td><strong>KS001236</strong></td>
                                            <td>Bayu Pratama Wijaya</td>
                                            <td>0814-5555-7777</td>
                                            <td>Dr. Lisa Handayani</td>
                                            <td>Anak</td>
                                            <td>31 Jul 2025, 08:00</td>
                                            <td><span class="badge badge-success">Terkonfirmasi</span></td>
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
                                        <tr>
                                            <td><strong>KS001237</strong></td>
                                            <td>Dewi Sartika</td>
                                            <td>0815-1111-2222</td>
                                            <td>Dr. Rahman Hakim</td>
                                            <td>THT</td>
                                            <td>31 Jul 2025, 14:00</td>
                                            <td><span class="badge badge-danger">Dibatalkan</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-info" title="Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>KS001238</strong></td>
                                            <td>Muhammad Iqbal</td>
                                            <td>0816-3333-4444</td>
                                            <td>Dr. Sarah Wijaya</td>
                                            <td>Umum</td>
                                            <td>01 Aug 2025, 09:30</td>
                                            <td><span class="badge badge-warning">Menunggu</span></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-success" title="Konfirmasi">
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
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
@endsection