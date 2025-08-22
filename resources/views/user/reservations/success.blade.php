@extends('layouts.user')

@section('title', 'Reservasi Berhasil - Klinik Sehat')

@section('content')
<div class="bg-primary-green text-white py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Reservasi Berhasil!</h1>
        <p class="lead">Terima kasih telah melakukan reservasi di Klinik Sehat</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h3 class="text-success mb-4">Reservasi Berhasil Dibuat!</h3>
                    
                    <div class="alert alert-success text-start">
                        <h5><i class="fas fa-info-circle"></i> Detail Reservasi Anda</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Kode Booking:</strong><br>
                                <span class="fs-4 text-primary-green fw-bold">{{ $reservation->code }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Status:</strong><br>
                                <span class="badge bg-warning text-dark fs-6">{{ $reservation->status }}</span>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Nama Pasien:</strong> {{ $reservation->patient_name }}<br>
                                <strong>No. HP:</strong> {{ $reservation->phone }}<br>
                                <strong>Dokter:</strong> {{ $reservation->doctor->name ?? '-' }}
                            </div>
                            <div class="col-md-6">
                                <strong>Poliklinik:</strong> {{ $reservation->polyclinic }}<br>
                                <strong>Harga:</strong> Rp {{ number_format($reservation->price, 0, ',', '.') }}<br>
                                <strong>Tanggal & Jam:</strong> {{ \Carbon\Carbon::parse($reservation->schedule)->format('d M Y, H:i') }}<br>
                               
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info text-start">
                        <h6><i class="fas fa-lightbulb"></i> Langkah Selanjutnya:</h6>
                        <ol class="mb-0">
                            <li>Simpan <strong>kode booking</strong> ini untuk keperluan check-in</li>
                            <li>Konfirmasi akan dikirim via WhatsApp dalam 15 menit</li>
                            <li>Datang 15 menit sebelum jadwal reservasi</li>
                            <li>Bawa kartu identitas dan kartu BPJS (jika ada)</li>
                        </ol>
                    </div>
                    
                    <div class="row g-3 mt-4">
                        <div class="col-md-4">
                            <a href="https://wa.me/62895385710207?text=Halo%20Klinik%20Sehat,%20saya%20baru%20saja%20melakukan%20reservasi%20dengan%20kode%20{{ $reservation->code }}" 
                               class="btn btn-success w-100" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp Klinik
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('user.reservations.check') }}" class="btn btn-primary-green w-100">
                                <i class="fas fa-search"></i> Cek Status
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('user.home') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-home"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 