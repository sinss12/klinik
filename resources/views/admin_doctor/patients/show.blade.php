@extends('layouts.app')

@section('title', 'Detail Pasien')
@section('subtitle', 'Informasi lengkap tentang pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Detail Pasien</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>No. RM</th>
                <td>{{ $patient->code }}</td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $patient->name }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $patient->gender }}</td>
            </tr>
            <tr>
                <th>Tanggal Lahir</th>
                <td>{{ \Carbon\Carbon::parse($patient->birthdate)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th>No. HP</th>
                <td>{{ $patient->phone }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $patient->address }}</td>
            </tr>
            <tr>
                <th>Total Kunjungan</th>
                <td>{{ $patient->visits }} kali</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-{{ $patient->status == 'Aktif' ? 'success' : 'warning' }}">
                        {{ $patient->status }}
                    </span>
                </td>
            </tr>
        </table>

        <a href="{{ route('admin_doctor.patients.index') }}" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection
