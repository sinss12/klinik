@extends('layouts.admin')

@section('title', 'Tambah Dokter')
@section('subtitle', 'Formulir untuk menambahkan dokter baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Tambah Dokter Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.doctors.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Dr. Sarah Wijaya, Sp.PD">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Spesialisasi</label>
                    <select name="specialization" class="form-control" required>
                        <option value="">-- Pilih Spesialisasi --</option>
                        <option value="Dokter Umum">Dokter Umum</option>
                        <option value="Dokter Gigi">Dokter Gigi</option>
                        <option value="Dokter Anak">Dokter Anak</option>
                        <option value="Dokter Jantung">Dokter Jantung</option>
                        <option value="Dokter Mata">Dokter Mata</option>
                        <option value="Dokter Kandungan">Dokter Kandungan</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone" class="form-control" required placeholder="Contoh: 0812xxxxxxx">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="Contoh: nama@klinik.com">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                        <option value="Cuti">Cuti</option>
                    </select>
                </div>

                <!-- Jadwal -->
                <div class="col-md-3">
                    <label class="form-label">Hari Aktif</label>
                    <select name="schedule_day" class="form-control">
                        <option value="">Pilih Hari</option>
                        <option value="Sen-Jum">Sen-Jum</option>
                        <option value="Sen-Sab">Sen-Sab</option>
                        <option value="Sel-Jum">Sel-Jum</option>
                        <option value="Rab-Sab">Rab-Sab</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jam Aktif</label>
                    <select name="schedule_time" class="form-control">
                        <option value="">Pilih Jam</option>
                        @for($i = 0; $i < 24; $i++)
                            @for($m = 0; $m < 60; $m += 30)
                                @php
                                    $hour = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $minute = str_pad($m, 2, '0', STR_PAD_LEFT);
                                    $next_hour = str_pad(($i + 1) % 24, 2, '0', STR_PAD_LEFT);
                                    $value = "$hour:$minute-" . "$next_hour:$minute";
                                @endphp
                                <option value="{{ $value }}">{{ $value }}</option>
                            @endfor
                        @endfor
                    </select>
                </div>

                <div class="col-md-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
