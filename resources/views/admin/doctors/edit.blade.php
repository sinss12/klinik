@extends('layouts.admin')

@section('title', 'Edit Dokter')
@section('subtitle', 'Formulir untuk mengubah data dokter')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Edit Data Dokter</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Spesialisasi</label>
                    <select name="specialization" class="form-control" required>
                        <option value="">-- Pilih Spesialisasi --</option>
                        <option value="Dokter Umum" {{ old('specialization', $doctor->specialization) == 'Dokter Umum' ? 'selected' : '' }}>Dokter Umum</option>
                        <option value="Dokter Gigi" {{ old('specialization', $doctor->specialization) == 'Dokter Gigi' ? 'selected' : '' }}>Dokter Gigi</option>
                        <option value="Dokter Anak" {{ old('specialization', $doctor->specialization) == 'Dokter Anak' ? 'selected' : '' }}>Dokter Anak</option>
                        <option value="Dokter Jantung" {{ old('specialization', $doctor->specialization) == 'Dokter Jantung' ? 'selected' : '' }}>Dokter Jantung</option>
                        <option value="Dokter Mata" {{ old('specialization', $doctor->specialization) == 'Dokter Mata' ? 'selected' : '' }}>Dokter Mata</option>
                        <option value="Dokter Kandungan" {{ old('specialization', $doctor->specialization) == 'Dokter Kandungan' ? 'selected' : '' }}>Dokter Kandungan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $doctor->email) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif" {{ old('status', $doctor->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('status', $doctor->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        <option value="Cuti" {{ old('status', $doctor->status) == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                    </select>
                </div>

                <!-- Jadwal -->
                <div class="col-md-3">
                    <label class="form-label">Hari Aktif</label>
                    <select name="schedule_day" class="form-control">
                        <option value="">Pilih Hari</option>
                        @foreach(['Sen-Jum','Sen-Sab','Sel-Jum','Rab-Sab','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                        <option value="{{ $day }}" {{ old('schedule_day', $doctor->schedule_day) == $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jam Aktif</label>
                    <select name="schedule_time" class="form-control">
                        <option value="">Pilih Jam</option>
                        @for($i = 0; $i < 24; $i++)
                            @for($m=0; $m < 60; $m +=30)
                            @php
                            $hour=str_pad($i, 2, '0' , STR_PAD_LEFT);
                            $minute=str_pad($m, 2, '0' , STR_PAD_LEFT);
                            $next_hour=str_pad(($i + 1) % 24, 2, '0' , STR_PAD_LEFT);
                            $value="$hour:$minute-" . "$next_hour:$minute" ;
                            @endphp
                            <option value="{{ $value }}" {{ old('schedule_time', $doctor->schedule_time) == $value ? 'selected' : '' }}>
                            {{ $value }}
                            </option>
                            @endfor
                            @endfor
                    </select>
                </div>

                <div class="col-md-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection