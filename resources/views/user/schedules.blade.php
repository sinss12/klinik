@extends('layouts.user')

@section('title', 'Jadwal Dokter - Klinik Sehat')

@section('content')
<div class="bg-primary-green text-white py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Jadwal Dokter</h1>
        <p class="lead">Pilih waktu yang sesuai dengan jadwal dokter yang tersedia</p>
    </div>
</div>

<div class="container py-5">
    <!-- Filter -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="doctor" class="form-control" placeholder="Nama dokter..." value="{{ request('doctor') }}">
                </div>
                <div class="col-md-3">
                    <select name="day" class="form-select">
                        <option value="">Semua Hari</option>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $day)
                            <option value="{{ $day }}" {{ request('day') == $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="polyclinic" class="form-control" placeholder="Poliklinik..." value="{{ request('polyclinic') }}">
                </div>
                <div class="col-md-3">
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

    <!-- Jadwal per Hari -->
    @php
        $schedules_by_day = $schedules->groupBy('day');
        $days_order = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    @endphp

    @foreach($days_order as $day)
        @if(isset($schedules_by_day[$day]))
        <div class="mb-5">
            <h3 class="text-primary-green mb-4">
                <i class="fas fa-calendar-day"></i> {{ $day }}
            </h3>
              <div class="row g-4">
                @foreach($schedules_by_day[$day] as $schedule)
                <div class="col-12 col-sm-6 col-lg-4">  
                    <div class="doctor-card">
                        <div class="mb-3">
                            <i class="fas fa-user-md text-primary-green fa-3x"></i>
                        </div>
                        <h5 class="text-primary-green">{{ $schedule->doctor->name }}</h5>
                        <p class="mb-2"><strong>{{ $schedule->polyclinic }}</strong></p>
                        <p class="mb-2">
                            <i class="fas fa-clock text-muted"></i>
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </p>
                        <p class="mb-3">
                            <i class="fas fa-users text-muted"></i>
                            Kuota: {{ $schedule->quota }} pasien
                        </p>
                        
                        @if($schedule->status === 'Aktif')
                            @php
                                $today = now()->format('l');
                                $current_time = now()->format('H:i');
                                $is_available = true;
                                
                                if($today === $day) {
                                    $is_available = $current_time < \Carbon\Carbon::parse($schedule->end_time)->format('H:i');
                                }
                                
                                // Check remaining quota (you'll need to implement this logic)
                                $remaining_quota = $schedule->quota; // This should be calculated from reservations
                            @endphp 
                            
                            @if($is_available && $remaining_quota > 0)
                                <a href="{{ route('user.reservations.create', ['schedule' => $schedule->id]) }}" class="btn btn-primary-green">
                                    <i class="fas fa-calendar-plus"></i> Reservasi
                                </a>
                                <small class="text-success d-block mt-2">
                                    <i class="fas fa-check-circle"></i> Tersedia ({{ $remaining_quota }} slot)
                                </small>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-times-circle"></i> Penuh/Tutup
                                </button>
                                <small class="text-danger d-block mt-2">
                                    @if($remaining_quota <= 0)
                                        <i class="fas fa-times-circle"></i> Kuota habis
                                    @else
                                        <i class="fas fa-clock"></i> Jam tutup
                                    @endif
                                </small>
                            @endif
                        @elseif($schedule->status === 'Cuti')
                            <button class="btn btn-warning" disabled>
                                <i class="fas fa-exclamation-triangle"></i> Cuti
                            </button>
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-times-circle"></i> Tidak Aktif
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach

    @if($schedules->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
        <h4>Jadwal tidak ditemukan</h4>
        <p>Coba ubah filter pencarian Anda</p>
    </div>
    @endif
</div>
@endsection