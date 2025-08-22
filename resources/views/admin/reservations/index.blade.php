@extends('layouts.admin')

@section('title', 'Manajemen Reservasi')
@section('subtitle', 'Kelola semua reservasi pasien di klinik')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Manajemen Reservasi</h5>
        <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Reservasi
        </a>

    </div>
    <div class="card-body">
        <!-- Filter -->
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label>Status</label>
                <select class="form-control">
                    <option>Semua Status</option>
                    <option>Terkonfirmasi</option>
                    <option>Menunggu</option>
                    <option>Dibatalkan</option>
                    <option>Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Poliklinik</label>
                <select class="form-control">
                    <option>Semua Poli</option>
                    <option>Umum</option>
                    <option>Gigi</option>
                    <option>Anak</option>
                    <option>Jantung</option>
                    <option>Mata</option>
                    <option>Kandungan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Tanggal</label>
                <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label>Cari</label>
                <input type="text" class="form-control" placeholder="Nama pasien atau kode...">
            </div>
        </div>

        <!-- Tabel -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pasien</th>
                        <th>HP</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Jadwal</th>
                        <th>Harga</th> <!-- Tambahan -->
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                    <tr>
                        <td><strong>{{ $reservation->code }}</strong></td>
                        <td>{{ $reservation->patient_name }}</td>
                        <td>{{ $reservation->phone }}</td>
                        <td>{{ $reservation->doctor->name ?? '-' }}</td>
                        <td>{{ $reservation->service->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($reservation->reservation_datetime)->format('d M Y, H:i') }}</td>

                        <td>
                            @if ($reservation->service)
                            Rp{{ number_format($reservation->service->price, 0, ',', '.') }}
                            @else
                            <em>-</em>
                            @endif
                        </td>
                        <!-- Tambahan -->
                        <td>
                            @if($reservation->status === 'Terkonfirmasi')
                            <span class="badge bg-success">{{ $reservation->status }}</span>
                            @elseif($reservation->status === 'Menunggu')
                            <span class="badge bg-warning text-dark">{{ $reservation->status }}</span>
                            @elseif($reservation->status === 'Dibatalkan')
                            <span class="badge bg-danger">{{ $reservation->status }}</span>
                            @else
                            <span class="badge bg-secondary">{{ $reservation->status }}</span>
                            @endif
                        </td>
                        <td>
                            <!-- Tombol Aksi -->
                            <div class="action-buttons">
                                <a href="{{ route('admin.reservations.edit', $reservation->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="{{ route('admin.reservations.sendReminder', $reservation->id) }}"
                                    class="btn btn-sm btn-warning"
                                    onclick="return confirm('Kirim reminder ke {{ $reservation->patient_name }}?')">
                                    <i class="fas fa-solid fa-bell"></i>
                                </a>



                                <form action="{{ route('admin.reservations.destroy', $reservation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>

                                @if ($reservation->status !== 'Terkonfirmasi')
                                <form action="{{ route('admin.reservations.check', $reservation->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm btn-success" title="Konfirmasi" onclick="return confirm('Konfirmasi reservasi ini?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>


                </td>

                </tr>
                <!-- Tambah data lainnya -->
                </tbody>
            </table>
        </div>
           <div class="mt-3 d-flex justify-content-end">
    {{ $reservations->links('pagination::bootstrap-5') }}
</div>
    </div>
</div>
@endsection