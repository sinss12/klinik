@extends('layouts.app')

@section('title', 'Edit Pasien')
@section('subtitle', 'Formulir untuk mengedit data pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Data Pasien</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin_doctor.patients.update', $patient->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>No. RM</label>
                <input type="text" class="form-control" value="{{ $patient->code }}" disabled>
            </div>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $patient->name) }}" required>
            </div>
            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="gender" class="form-control" required>
                    <option value="Laki-laki" {{ $patient->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $patient->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate', $patient->birthdate) }}" required>
            </div>
            <div class="mb-3">
                <label>No. HP</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="address" class="form-control" required>{{ old('address', $patient->address) }}</textarea>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Aktif" {{ $patient->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ $patient->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin_doctor.patients.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
