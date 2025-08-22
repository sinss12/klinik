@extends('layouts.app')

@section('title', 'Tambah Reservasi')
@section('subtitle', 'Buat reservasi baru untuk pasien')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Reservasi Baru</h4>

    <form action="{{ route('admin_doctor.reservations.store') }}" method="POST">
        @csrf

        @include('admin.reservations.form', ['reservation' => null])

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin_doctor.reservations.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
