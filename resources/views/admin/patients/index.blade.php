{{-- resources/views/admin/patients/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('subtitle', 'Daftar pasien yang terdaftar di klinik')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Pasien</h5>
        <a href="{{ route('admin.patients.create') }}" class="btn btn-primary">Tambah Pasien</a>
    </div>
    <div class="card-body">
        {{-- Filter Section --}}
        <form method="GET" action="{{ route('admin.patients.index') }}" class="mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Cari Pasien</label>
            <input type="text" name="keyword" class="form-control" placeholder="Nama, No. RM, atau No. HP..." value="{{ request('keyword') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Semua">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="gender" class="form-control">
                <option value="Semua">Semua</option>
                <option value="Laki-laki" {{ request('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ request('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-info w-100">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
    </div>
</form>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tgl Lahir</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Kunjungan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                <tr>
                    <td><strong>{{ $patient->code }}</strong></td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->gender }}</td>
                    <td>{{ \Carbon\Carbon::parse($patient->birthdate)->translatedFormat('d M Y') }}</td>
                    <td>{{ $patient->phone }}</td>
                    <td>{{ $patient->address }}</td>
                    <td>{{ $patient->visits }} kali</td>
                    <td>
                        <span class="badge bg-{{ $patient->status == 'Aktif' ? 'success' : 'warning' }}">
                            {{ $patient->status }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            <a href="{{ route('admin.patients.print', $patient->id) }}" class="btn btn-sm btn-danger" title="Cetak PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>

                            <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
       <div class="mt-3 d-flex justify-content-end">
    {{ $patients->links('pagination::bootstrap-5') }}
</div>
</div>
@endsection