<div class="mb-3">
    <label for="patient_name" class="form-label">Nama Pasien</label>
    <input type="text" name="patient_name" id="patient_name" class="form-control"
           value="{{ old('patient_name', $reservation->patient_name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="phone" class="form-label">No. Telepon</label>
    <input type="text" name="phone" id="phone" class="form-control"
           value="{{ old('phone', $reservation->phone ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="doctor_id" class="form-label">Dokter</label>
    <select name="doctor_id" id="doctor_id" class="form-control" required>
        <option value="">-- Pilih Dokter --</option>
        @foreach($doctors as $doctor)
            <option value="{{ $doctor->id }}"
                {{ old('doctor_id', $reservation->doctor_id ?? '') == $doctor->id ? 'selected' : '' }}>
                {{ $doctor->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="polyclinic" class="form-label">Poliklinik</label>
    <select name="polyclinic" id="polyclinic" class="form-control" required>
        @foreach(['Umum', 'Gigi', 'Anak', 'THT'] as $poli)
            <option value="{{ $poli }}"
                {{ old('polyclinic', $reservation->polyclinic ?? '') == $poli ? 'selected' : '' }}>
                {{ $poli }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="reservation_datetime" class="form-label">Tanggal & Waktu</label>
    <input type="datetime-local" name="reservation_datetime" id="reservation_datetime" class="form-control"
           value="{{ old('reservation_datetime', isset($reservation) ? \Carbon\Carbon::parse($reservation->reservation_datetime)->format('Y-m-d\TH:i') : '') }}"
           required>
</div>

<div class="mb-3">
    <label for="price" class="form-label">Harga Layanan (Rp)</label>
    <input type="number" name="price" id="price" class="form-control"
           value="{{ old('price', $reservation->price ?? '') }}" required>
</div>

@if(isset($reservation))
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-control">
            @foreach(['menunggu', 'terkonfirmasi', 'selesai', 'dibatalkan'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $reservation->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>
@endif
