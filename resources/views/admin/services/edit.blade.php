@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('subtitle', 'Formulir untuk mengedit data layanan atau poliklinik')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Edit Layanan: <strong>{{ $service->name }}</strong></h5>
    </div>
    <div class="card-body">
     <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
    @csrf
    @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Layanan</label>
                <input type="text" class="form-control" value="{{ $service->code }}" disabled>
            </div>

           <div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <select name="name" id="name" class="form-select" required>
        <option value="" disabled>-- Pilih Layanan --</option>
        <option value="Poliklinik Umum" {{ old('name', $service->name) == 'Poliklinik Umum' ? 'selected' : '' }}>Poliklinik Umum</option>
        <option value="Poliklinik Gigi" {{ old('name', $service->name) == 'Poliklinik Gigi' ? 'selected' : '' }}>Poliklinik Gigi</option>
        <option value="Poliklinik Anak" {{ old('name', $service->name) == 'Poliklinik Anak' ? 'selected' : '' }}>Poliklinik Anak</option>
        <option value="Poliklinik THT" {{ old('name', $service->name) == 'Poliklinik THT' ? 'selected' : '' }}>Poliklinik THT</option>
        <option value="Poliklinik Kandungan" {{ old('name', $service->name) == 'Poliklinik Kandungan' ? 'selected' : '' }}>Poliklinik Kandungan</option>
    </select>
</div>


            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Poliklinik" {{ old('category', $service->category) == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
                    <option value="Pemeriksaan" {{ old('category', $service->category) == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                    <option value="Tindakan" {{ old('category', $service->category) == 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
                    <option value="Konsultasi" {{ old('category', $service->category) == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Tarif (Rp)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $service->price) }}" required>
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Durasi (Menit)</label>
                <input type="number" name="duration" class="form-control" value="{{ old('duration', $service->duration) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="Aktif" {{ old('status', $service->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status', $service->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
