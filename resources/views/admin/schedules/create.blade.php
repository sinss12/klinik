@extends('layouts.admin')

@section('title', 'Tambah Jadwal Praktik')
@section('subtitle', 'Formulir untuk menambahkan jadwal praktik baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Tambah Jadwal Praktik</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="doctor_id" class="form-label">Nama Dokter</label>
                <select name="doctor_id" id="doctor_id" class="form-select" required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="polyclinic">Poliklinik</label>
                <select name="polyclinic" id="polyclinic" class="form-control" required>
                    <option value="">-- Pilih Poliklinik --</option>
                    @foreach ($polyclinic as $poli)
                    <option value="{{ $poli }}" {{ old('polyclinic') == $poli ? 'selected' : '' }}>
                        {{ $poli }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="day" class="form-label">Hari</label>
                <select name="day" id="day" class="form-select" required>
                    <option value="">-- Pilih Hari --</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                    <option value="{{ $day }}" {{ old('day') == $day ? 'selected' : '' }}>{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="start_time" class="form-label">Jam Mulai</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="end_time" class="form-label">Jam Selesai</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" value="{{ old('end_time') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="quota" class="form-label">Kuota Pasien</label>
                <input type="number" name="quota" id="quota" class="form-control" value="{{ old('quota') }}" min="1" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Cuti" {{ old('status') == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection