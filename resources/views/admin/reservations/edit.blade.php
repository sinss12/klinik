@extends('layouts.admin')

@section('title', 'Edit Reservasi')
@section('subtitle', 'Perbarui data reservasi pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Reservasi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Pasien</label>
                <input type="text" name="patient_name" class="form-control"
                    value="{{ old('patient_name', $reservation->patient_name) }}">
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ old('phone', $reservation->phone) }}">
            </div>

            <div class="mb-3">
                <label>Dokter</label>
                <select name="doctor_id" class="form-control">
                    @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                        {{ $doctor->id == old('doctor_id', $reservation->doctor_id) ? 'selected' : '' }}>
                        {{ $doctor->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Poli</label>
                <select name="polyclinic" class="form-control" id="polyclinic">
                    @foreach($services as $service)
                    <option value="{{ $service->id }}"
                        {{ $service->id == old('polyclinic', $reservation->polyclinic) ? 'selected' : '' }}>
                        {{ $service->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="text" id="price" class="form-control"
                    value="Rp.{{ number_format(old('price',$reservation->service->price), 0, ',', '.') }}" readonly>
            </div>

            <div class="mb-3">
                <label>Jadwal</label>
                <input type="datetime-local" name="reservation_datetime" class="form-control"
                    value="{{ old('reservation_datetime', \Carbon\Carbon::parse($reservation->reservation_datetime)->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Menunggu" {{ old('status', $reservation->status) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Terkonfirmasi" {{ old('status', $reservation->status) == 'Terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                    <option value="Dibatalkan" {{ old('status', $reservation->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="Selesai" {{ old('status', $reservation->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('polyclinic').addEventListener('change', function() {
        let services = @json($services);
        let selected = services.find(s => s.id == this.value);
        document.getElementById('price').value = selected ? new Intl.NumberFormat('id-ID').format(selected.price) : '';
    });
</script>
@endsection