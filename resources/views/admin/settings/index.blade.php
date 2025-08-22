@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('subtitle', 'Manajemen Pengaturan Sistem')

@section('content')
<div class="row g-4">

    {{-- General Settings --}}
    <div class="col-md-6">
        <form action="{{ route('admin.settings.updateGeneral') }}" method="POST" class="card">
            @csrf
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">Pengaturan Umum</h5>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama Klinik</label>
                    <input type="text" name="clinic_name" class="form-control" value="{{ config('settings.clinic_name') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="3">{{ config('settings.address') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ config('settings.phone') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ config('settings.email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control" value="{{ config('settings.whatsapp') }}">
                </div>
            </div>
        </form>
    </div>

    {{-- System Settings --}}
    <div class="col-md-6">
        <form action="{{ route('admin.settings.updateSystem') }}" method="POST" class="card">
            @csrf
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">Pengaturan Sistem</h5>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Zona Waktu</label>
                    <select name="timezone" class="form-control">
                        <option {{ config('settings.timezone') == 'WIB (UTC+7)' ? 'selected' : '' }}>WIB (UTC+7)</option>
                        <option {{ config('settings.timezone') == 'WITA (UTC+8)' ? 'selected' : '' }}>WITA (UTC+8)</option>
                        <option {{ config('settings.timezone') == 'WIT (UTC+9)' ? 'selected' : '' }}>WIT (UTC+9)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Format Tanggal</label>
                    <select name="date_format" class="form-control">
                        <option {{ config('settings.date_format') == 'DD/MM/YYYY' ? 'selected' : '' }}>DD/MM/YYYY</option>
                        <option {{ config('settings.date_format') == 'MM/DD/YYYY' ? 'selected' : '' }}>MM/DD/YYYY</option>
                        <option {{ config('settings.date_format') == 'YYYY-MM-DD' ? 'selected' : '' }}>YYYY-MM-DD</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mata Uang</label>
                    <select name="currency" class="form-control">
                        <option {{ config('settings.currency') == 'Rupiah (Rp)' ? 'selected' : '' }}>Rupiah (Rp)</option>
                        <option {{ config('settings.currency') == 'Dollar ($)' ? 'selected' : '' }}>Dollar ($)</option>
                    </select>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="auto_reminder" {{ config('settings.auto_reminder') ? 'checked' : '' }}>
                    <label class="form-check-label">Pengingat Otomatis</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="sms_notification" {{ config('settings.sms_notification') ? 'checked' : '' }}>
                    <label class="form-check-label">Notifikasi SMS</label>
                </div>
            </div>
        </form>
    </div>

    {{-- Notification Settings --}}
    <div class="col-md-6">
        <form action="{{ route('admin.settings.updateNotification') }}" method="POST" class="card">
            @csrf
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">Pengaturan Notifikasi</h5>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Template WhatsApp Konfirmasi</label>
                    <textarea name="wa_template_confirmation" class="form-control" rows="4">{{ config('settings.wa_template_confirmation') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Template WhatsApp Pengingat</label>
                    <textarea name="wa_template_reminder" class="form-control" rows="4">{{ config('settings.wa_template_reminder') }}</textarea>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
