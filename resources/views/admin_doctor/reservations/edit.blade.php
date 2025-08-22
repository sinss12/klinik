@extends('layouts.app')

@section('title', 'Edit Reservasi')
@section('subtitle', 'Perbarui informasi reservasi pasien')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Reservasi</h4>

    <form action="{{ route('admin_doctor.reservations.update', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin_doctor.reservations.form', ['reservation' => $reservation])

        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('admin_doctor.reservations.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
