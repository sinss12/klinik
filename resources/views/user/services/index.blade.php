@extends('layouts.user')
@section('title', 'Layanan Kami')
@section('content')
<!-- Layanan -->
<div class="page">
    <div class="page-header">
        <h2>Layanan Kami</h2>
        <p>Berbagai layanan kesehatan komprehensif untuk keluarga</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="services-filter mb-4">
        <form method="GET" action="{{ route('services.search') }}" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari layanan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-control">
                    <option value="">Semua Kategori</option>
                    <option value="Poliklinik" {{ request('category') == 'Poliklinik' ? 'selected' : '' }}>Poliklinik</option>
                    <option value="Pemeriksaan" {{ request('category') == 'Pemeriksaan' ? 'selected' : '' }}>Pemeriksaan</option>
                    <option value="Tindakan" {{ request('category') == 'Tindakan' ? 'selected' : '' }}>Tindakan</option>
                    <option value="Konsultasi" {{ request('category') == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    <div class="services-grid">
        @forelse ($services as $service)
        <div class="service-card">
            <div class="service-header">
                <i class="{{ $service->icon }}" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <h3>{{ $service->name }}</h3>
                <span class="service-category badge bg-info">{{ $service->category }}</span>
            </div>
            <div class="service-body">
                <p>{{ $service->description }}</p>
                @if($service->features && count($service->features) > 0)
                <ul class="service-features">
                    @foreach($service->features as $feature)
                    <li><i class="fas fa-check"></i> {{ $feature }}</li>
                    @endforeach
                </ul>
                @endif
                <div class="service-info mt-3">
                    <div class="service-price">
                        <strong>{{ $service->formatted_price }}</strong>
                    </div>
                    <div class="service-duration">
                        <i class="fas fa-clock"></i> {{ $service->formatted_duration }}
                    </div>
                </div>
                <div class="service-actions mt-3">
                    <a href="{{ route('services.show', $service->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-info-circle"></i> Detail
                    </a>
                    <a href="{{ route('appointments.create', ['service' => $service->id]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-calendar-plus"></i> Buat Janji
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i>
                Tidak ada layanan yang tersedia saat ini.
            </div>
        </div>
        @endforelse
    </div>

    @if($services->isEmpty() && (request('search') || request('category')))
    <div class="text-center mt-4">
        <a href="{{ route('services.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Lihat Semua Layanan
        </a>
    </div>
    @endif
</div>

<style>
.services-filter {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.service-card {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.service-header {
    text-align: center;
    margin-bottom: 15px;
}

.service-header h3 {
    color: #2c3e50;
    margin: 10px 0;
}

.service-category {
    font-size: 0.8rem;
}

.service-features {
    list-style: none;
    padding: 0;
}

.service-features li {
    padding: 5px 0;
    color: #555;
}

.service-features li i {
    color: #28a745;
    margin-right: 8px;
}

.service-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-top: 1px solid #eee;
}

.service-price {
    color: #007bff;
    font-size: 1.1rem;
}

.service-duration {
    color: #6c757d;
    font-size: 0.9rem;
}

.service-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .service-info {
        flex-direction: column;
        gap: 10px;
    }
    
    .service-actions {
        flex-direction: column;
    }
}
</style>
@endsection