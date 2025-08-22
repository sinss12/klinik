@extends('layouts.admin')
@section('title', 'Jadwal Dokter')
@section('subtitle', 'Pengaturan jadwal praktik dokter')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Jadwal Praktik: {{ $doctor->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.doctors.schedule.update', $doctor->id) }}" method="POST">
            @csrf
            @method('PUT')

            @php
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            @endphp

            @foreach ($days as $day)
                <div class="mb-3">
                    <label for="{{ strtolower($day) }}" class="form-label">{{ $day }}</label>
                    <input type="text" name="{{ strtolower($day) }}" id="{{ strtolower($day) }}" class="form-control"
                        value="{{ old(strtolower($day), $doctor[strtolower($day)]) }}"
                        placeholder="Contoh: 08:00-12:00 atau kosong jika libur">
                </div>
            @endforeach

            <div class="text-end">
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
