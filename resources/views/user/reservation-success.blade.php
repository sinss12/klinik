@extends('layouts.user')

@section('title', 'Reservasi Berhasil')

@section('content')
    <div class="alert alert-success mt-4">
        <h4>Reservasi Berhasil!</h4>
        <p>Terima kasih telah melakukan reservasi. Kami akan segera menghubungi Anda.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
    </div>
@endsection
