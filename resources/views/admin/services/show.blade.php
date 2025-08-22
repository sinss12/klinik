@extends('layouts.admin')

@section('title', 'Detail Layanan')
@section('subtitle', 'Informasi lengkap layanan/poliklinik')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Detail Layanan</h5>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama Layanan</dt>
            <dd class="col-sm-9">{{ $service->name }}</dd>

            <dt class="col-sm-3">Kategori</dt>
            <dd class="col-sm-9">{{ $service->category }}</dd>

            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">
                {{ $service->description ?? '-' }}
            </dd>

            <dt class="col-sm-3">Tarif</dt>
            <dd class="col-sm-9">Rp {{ number_format($service->price, 0, ',', '.') }}</dd>

            <dt class="col-sm-3">Durasi</dt>
            <dd class="col-sm-9">{{ $service->duration }} menit</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                @if ($service->status)
                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Aktif</span>
                @else
                <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Tidak Aktif</span>
                @endif
            </dd>

            <dt class="col-sm-3">Dibuat Pada</dt>
            <dd class="col-sm-9">
                {{ $service->created_at ? $service->created_at->format('d M Y H:i') : '-' }}
            </dd>


            <dt class="col-sm-3">Terakhir Diperbarui</dt>
            <dd class="col-sm-9">
                {{ $service->updated_at ? $service->updated_at->format('d M Y H:i') : '-' }}
            </dd>

        </dl>
    </div>
</div>
@endsection