@extends('layouts.user')

@section('title', 'Beranda - Klinik Sehat')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Klinik Sehat</h1>
                <p class="lead mb-4">Reservasi online mudah dan cepat. Dapatkan pelayanan kesehatan terbaik dengan dokter berpengalaman.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('user.reservations.create') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-calendar-plus"></i> Buat Reservasi
                    </a>
                    <a href="{{ route('user.schedules') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-clock"></i> Lihat Jadwal
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-user-md" style="font-size: 200px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="text-primary-green">Mengapa Memilih Klinik Sehat?</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-user-md text-primary-green fa-2x"></i>
                    </div>
                    <h5 class="mt-3">Dokter Berpengalaman</h5>
                    <p>Tim medis profesional dengan pengalaman bertahun-tahun</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock text-primary-green fa-2x"></i>
                    </div>
                    <h5 class="mt-3">Reservasi Online</h5>
                    <p>Booking mudah 24/7 tanpa perlu antri</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-hospital text-primary-green fa-2x"></i>
                    </div>
                    <h5 class="mt-3">Fasilitas Lengkap</h5>
                    <p>Peralatan medis modern dan ruangan nyaman</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-heart text-primary-green fa-2x"></i>
                    </div>
                    <h5 class="mt-3">Pelayanan Ramah</h5>
                    <p>Staff medis yang peduli dan profesional</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Utama -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="text-primary-green">Layanan Unggulan</h2>
                <p>Berbagai layanan kesehatan untuk kebutuhan Anda</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($featured_services->take(4) as $service)
            <div class="col-md-6 col-lg-3">
                <div class="service-card card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if($service->category == 'Poliklinik')
                                <i class="fas fa-stethoscope text-primary-green fa-3x"></i>
                            @elseif($service->category == 'Pemeriksaan')
                                <i class="fas fa-microscope text-primary-green fa-3x"></i>
                            @else
                                <i class="fas fa-user-md text-primary-green fa-3x"></i>
                            @endif
                        </div>
                        <h5 class="card-title">{{ $service->name }}</h5>
                        <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                        <p class="text-primary-green fw-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('user.services') }}" class="btn btn-primary-green btn-lg">
                Lihat Semua Layanan <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Informasi Kontak -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3 class="text-primary-green mb-4">Hubungi Kami</h3>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-green text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Telepon</h6>
                                <p class="mb-0">0895385710207</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-green text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">WhatsApp</h6>
                                <p class="mb-0">0895385710207</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-green text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Alamat</h6>
                                <p class="mb-0">Jl. Kesehatan No. 123, Bandar Lampung</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.2176890738503!2d105.26675831476291!3d-5.395092496046901!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40dae8e2b123ab%3A0x4027a76e352fa800!2sBandar%20Lampung%2C%20Lampung!5e0!3m2!1sen!2sid!4v1644472823456!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection