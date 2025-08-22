@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('subtitle', 'Formulir untuk menambahkan layanan atau poliklinik')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Tambah Layanan Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.services.store') }}" method="POST">
            @csrf
           <div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <select name="name" id="name" class="form-select" required>
        <option value="" disabled selected>-- Pilih Layanan --</option>
        <option value="Poliklinik Umum" {{ old('name') == 'Poliklinik Umum' ? 'selected' : '' }}>Poliklinik Umum</option>
        <option value="Poliklinik Gigi" {{ old('name') == 'Poliklinik Gigi' ? 'selected' : '' }}>Poliklinik Gigi</option>
        <option value="Poliklinik Anak" {{ old('name') == 'Poliklinik Anak' ? 'selected' : '' }}>Poliklinik Anak</option>
        <option value="Poliklinik Jantung" {{ old('name') == 'Poliklinik Jantung' ? 'selected' : '' }}>Poliklinik Jantung</option>
        <option value="Poliklinik Mata" {{ old('name') == 'Poliklinik Mata' ? 'selected' : '' }}>Poliklinik Mata</option>
        <option value="Poliklinik Kandungan" {{ old('name') == 'Poliklinik Kandungan' ? 'selected' : '' }}>Poliklinik Kandungan</option>
    </select>
</div>

            <div class="mb-3">
                <label for="category" class="form-label">Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Poliklinik" {{ old('category') == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
                    <option value="Pemeriksaan" {{ old('category') == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                    <option value="Tindakan" {{ old('category') == 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
                    <option value="Konsultasi" {{ old('category') == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Tuliskan deskripsi layanan...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Tarif (Rp)</label>
                <input type="text" name="price" class="form-control" required pattern="[0-9]*" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 50000" value="{{ old('price') }}">
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Durasi (Menit)</label>
                <input type="text" name="duration" class="form-control" required pattern="[0-9]*" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 30" value="{{ old('duration') }}">
            </div>

            <div class="text-end">
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
