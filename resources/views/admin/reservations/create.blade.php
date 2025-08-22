@extends('layouts.admin')

@section('title', 'Tambah Reservasi')
@section('subtitle', 'Buat reservasi baru untuk pasien')

@section('content')
<div class="card">
    <div class="card-header">
    <h4 class="mb-4">Tambah Reservasi Baru</h4>
    </div>

    <div class="card-body">
    <form action="{{ route('admin.reservations.store') }}" method="POST">
        @csrf

    <div class="mb-3">
    <label>Nama Pasien</label>
    <input type="text" name="patient_name" class="form-control" required>
</div>

<div class="mb-3">
    <label>No. Telepon</label>
    <input type="text" name="phone" class="form-control" required>
</div>

<div class="mb-3">
    <label>Dokter</label>
    <select name="doctor_id" class="form-select" required>
        <option value="">Pilih Dokter</option>
        @foreach($doctors as $doctor)
        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Poliklinik / Layanan</label>
    <select name="polyclinic" id="serviceSelect" class="form-select" required>
        <option value="">Pilih Layanan</option>
        @foreach($services as $service)
        <option value="{{ $service->id }}" data-price="{{ $service->price }}">
            {{ $service->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Harga</label>
    <input type="number" name="price" id="priceInput" class="form-control" readonly>
</div>

<div class="mb-3">
    <label>Tanggal Reservasi</label>
    <input type="datetime-local" name="reservation_datetime" class="form-control" required>
</div>

<button type="submit" class="btn btn-success">Simpan</button>
</form>
</div>

<script>
    document.getElementById('serviceSelect').addEventListener('change', function() {
        let price = this.options[this.selectedIndex].getAttribute('data-price');
        document.getElementById('priceInput').value = price ?? 0;
    });
</script>

        
        
    </form>
</div>
@endsection
