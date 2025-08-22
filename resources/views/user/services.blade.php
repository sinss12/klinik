@extends('layouts.user')

@section('title', 'Layanan - Klinik Sehat')

@section('content')
<div class="bg-primary-green text-white py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Layanan & Poliklinik</h1>
        <p class="lead">Berbagai layanan kesehatan terlengkap untuk kebutuhan Anda</p>
    </div>
</div>

<div class="container py-5">
    <!-- Filter -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari layanan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="Poliklinik" {{ request('category') == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
                        <option value="Pemeriksaan" {{ request('category') == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                        <option value="Tindakan" {{ request('category') == 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
                        <option value="Konsultasi" {{ request('category') == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary-green w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
        <div class="col-lg-4 text-end">
            <a href="{{ route('user.reservations.create') }}" class="btn btn-primary-green btn-lg">
                <i class="fas fa-calendar-plus"></i> Buat Reservasi
            </a>
        </div>
    </div>

    <!-- Layanan Cards -->
    <div class="row g-4">
        @forelse($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="service-card card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            @if($service->category == 'Poliklinik')
                                <i class="fas fa-stethoscope text-primary-green fa-2x"></i>
                            @elseif($service->category == 'Pemeriksaan')
                                <i class="fas fa-microscope text-primary-green fa-2x"></i>
                            @elseif($service->category == 'Tindakan')
                                <i class="fas fa-tools text-primary-green fa-2x"></i>
                            @else
                                <i class="fas fa-user-md text-primary-green fa-2x"></i>
                            @endif
                        </div>
                        <span class="badge bg-primary-green">{{ $service->category }}</span>
                    </div>
                    <h5 class="card-title">{{ $service->name }}</h5>
                    <p class="card-text text-muted">{{ $service->description }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="text-primary-green fs-5">Rp {{ number_format($service->price, 0, ',', '.') }}</strong>
                            <small class="text-muted d-block">{{ $service->duration }} menit</small>
                        </div>
                        <a href="{{ route('user.reservations.create', ['service' => $service->id]) }}" class="btn btn-primary-green btn-sm">
                            <i class="fas fa-calendar-plus"></i> Book
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4>Layanan tidak ditemukan</h4>
                <p>Coba ubah kata kunci pencarian Anda</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($services->hasPages())
    <div class="d-flex justify-content-center mt-5">
        {{ $services->links() }}
    </div>
    @endif
</div>
@endsection