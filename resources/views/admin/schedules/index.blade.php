@extends('layouts.admin')
@section('title', 'Jadwal Dokter')
@section('subtitle', 'Kelola jadwal praktik dokter di klinik')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Jadwal Praktik Dokter</h5>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Jadwal
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" name="doctor" class="form-control" placeholder="Cari Nama Dokter">
            </div>
            <div class="col-md-3">
                <select name="day" class="form-select">
                    <option value="">Semua Hari</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                        <option value="{{ $day }}">{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="polyclinic" class="form-control" placeholder="Cari Poliklinik">
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Dokter</th>
                        <th>Poliklinik</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->doctor->name }}</td>
                            <td>{{ $schedule->polyclinic }}</td>
                            <td>{{ $schedule->day }}</td>
                            <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>

                            <td>{{ $schedule->quota }} pasien</td>
                            <td>
                                @if($schedule->status === 'Aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($schedule->status === 'Cuti')
                                    <span class="badge bg-warning text-dark">Cuti</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.schedules.show', $schedule->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.schedules.edit', $schedule->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.schedules.destroy', $schedule->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada jadwal ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

      <div class="mt-3 d-flex justify-content-end">
    {{ $schedules->links('pagination::bootstrap-5') }}
</div>

    </div>
</div>
@endsection
