    @extends('layouts.admin')
    @section('title', 'Data Dokter')
    @section('subtitle', 'Daftar dokter yang terdaftar di klinik')

    @section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Data Dokter</h5>
            <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
                <i class="fas fa-user-md"></i> Tambah Dokter
            </a>
        </div>
        <div class="card-body">
            <!-- Filter Section -->
            <form method="GET" action="{{ route('admin.doctors.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Dokter</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama dokter atau spesialisasi...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Spesialisasi</label>
                        <select name="specialization" class="form-control">
                            <option value="">Semua Spesialisasi</option>
                            @foreach(['Dokter Umum', 'Dokter Gigi', 'Dokter Anak', 'Dokter Jantung', 'Dokter Mata', 'Dokter Kandungan'] as $spec)
                            <option value="{{ $spec }}" {{ request('specialization') == $spec ? 'selected' : '' }}>
                                {{ $spec }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            @foreach(['Aktif', 'Tidak Aktif', 'Cuti'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-info w-100"><i class="fas fa-search"></i> Cari</button>
                    </div>
                </div>
            </form>

            <!-- Table Section -->
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>No. STR</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Jadwal Aktif</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctors as $doctor)
                        <tr>
                            <td>
                                <div class="user-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                    {{ strtoupper(collect($doctor->name)->map(fn($n) => Str::substr($n, 0, 1))->join('')) }}
                                </div>
                            </td>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->specialization }}</td>
                            <td>{{ $doctor->str_number }}</td>
                            <td>{{ $doctor->phone }}</td>
                            <td>{{ $doctor->email }}</td>
                            <td>{{ $doctor->schedule ?? '-' }}</td>
                            @php
                            $badge = match($doctor->status ?? '') {
                            'Aktif' => 'success',
                            'Cuti' => 'warning',
                            default => 'secondary'
                            };
                            @endphp
                            <td>
                                <span class="badge bg-{{ $badge }}">{{ $doctor->status ?? '-' }}</span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.doctors.show', $doctor->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.doctors.schedule', $doctor->id) }}" class="btn btn-sm btn-success" title="Jadwal">
                                        <i class="fas fa-calendar-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.doctors.delete', $doctor->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokter ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Tidak ada data dokter.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection