    @extends('layouts.admin')

    @section('title', 'Layanan & Poliklinik')

    @section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Layanan & Poliklinik</h5>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Layanan
            </a>
        </div>

        <div class="card-body">
            <!-- Filter Section -->
            <form method="GET" action="{{ route('admin.services.index') }}" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Cari Layanan</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama layanan atau kode..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="">Semua Kategori</option>
                        <option value="Poliklinik" {{ request('category') == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
                        <option value="Pemeriksaan" {{ request('category') == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                        <option value="Tindakan" {{ request('category') == 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
                        <option value="Konsultasi" {{ request('category') == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-info w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Tarif</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                        <tr>
                            <td><strong>{{ $service->code }}</strong></td>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->category }}</td>
                            <td>{{ $service->description }}</td>
                            <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td>{{ $service->duration }} menit</td>
                            <td>
                                <span class="badge {{ $service->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $service->status }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data layanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection