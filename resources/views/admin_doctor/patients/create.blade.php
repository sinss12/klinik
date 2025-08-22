@extends('layouts.app')

@section('title', 'Tambah Pasien')
@section('subtitle', 'Formulir untuk menambahkan pasien baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Pasien Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin_doctor.patients.store') }}" method="POST">
            @csrf
            {{-- Code otomatis di-backend --}}
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}" required>
            </div>
            <div class="mb-3">
                <label>No. HP</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin_doctor.patients.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
