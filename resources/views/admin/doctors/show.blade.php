@extends('layouts.admin')
@section('title', 'Detail Dokter')
@section('subtitle', 'Informasi lengkap tentang dokter')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title">Detail Dokter</h5>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nomor STR</dt>
            <dd class="col-sm-9">{{ $doctor->str_number }}</dd>

            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $doctor->name }}</dd>

            <dt class="col-sm-3">Spesialisasi</dt>
            <dd class="col-sm-9">{{ $doctor->specialization }}</dd>

            <dt class="col-sm-3">No HP</dt>
            <dd class="col-sm-9">{{ $doctor->phone }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $doctor->email }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                <span class="badge bg-{{ $doctor->status == 'Aktif' ? 'success' : ($doctor->status == 'Cuti' ? 'warning text-dark' : 'secondary') }}">
                    {{ $doctor->status }}
                </span>
            </dd>

            <dt class="col-sm-3">Jadwal Aktif</dt>
            <dd class="col-sm-9">
                @php
                    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                @endphp
                <ul class="list-unstyled mb-0">
                    @foreach ($days as $day)
                        <li><strong>{{ $day }}:</strong> {{ $doctor->schedule ?? '-' }}</li>
                    @endforeach
                </ul>
            </dd>
        </dl>
        <div class="text-end">
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
