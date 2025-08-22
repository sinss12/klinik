@extends('layouts.admin')

@section('title', 'Detail Jadwal Praktik')
@section('subtitle', 'Informasi lengkap tentang jadwal praktik dokter')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Detail Jadwal Praktik</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Nama Dokter</th>
                <td>{{ $schedule->doctor->name }}</td>
            </tr>
            <tr>
                <th>Poliklinik</th>
                <td>{{ $schedule->polyclinic }}</td>
            </tr>
            <tr>
                <th>Hari</th>
                <td>{{ $schedule->day }}</td>
            </tr>
            <tr>
                <th>Jam Praktik</th>
                 <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>

            </tr>
            <tr>
                <th>Kuota</th>
                 <td>{{ $schedule->quota }}</td>

            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $schedule->status == 'Aktif' ? 'success' : 'secondary' }}">
                        {{ $schedule->status ?? 'Tidak diketahui' }}
                    </span>
                </td>
            </tr>
        </table>

        <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection
