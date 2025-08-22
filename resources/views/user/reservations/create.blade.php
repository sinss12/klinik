@extends('layouts.user')

@section('title', 'Buat Reservasi - Klinik Sehat')

@section('content')
<div class="bg-primary-green text-white py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Buat Reservasi</h1>
        <p class="lead">Isi form di bawah ini untuk membuat janji temu dengan dokter</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Alert Errors -->
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="card shadow">
                <div class="card-body p-5">
                    <form action="{{ route('user.reservations.store') }}" method="POST" id="reservationForm">
                        @csrf

                        <!-- Step 1: Pilih Layanan -->
                        <div class="step-section" id="step1">
                            <h4 class="text-primary-green mb-4">
                                <span class="badge bg-primary-green rounded-circle me-2">1</span>
                                Pilih Layanan & Dokter
                            </h4>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Poliklinik/Layanan <span class="text-danger">*</span></label>
                                    <select name="service_id" class="form-select" required onchange="loadDoctors()">
                                        <option value="">Pilih Layanan</option>
                                        @foreach($services as $service)
                                        <option value="{{ $service->id }}"
                                            data-price="{{ $service->price }}"
                                            {{ old('service_id', request('service')) == $service->id ? 'selected' : '' }}>
                                            {{ $service->name }} - {{ $service->category }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Harga Layanan</label>
                                    <input type="text" class="form-control" id="servicePrice" readonly>

                                    <input type="hidden" name="price" id="hiddenPrice">
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label">Dokter & Jadwal <span class="text-danger">*</span></label>
                                    <select name="schedule_id" class="form-select" required onchange="updateScheduleInfo()" id="scheduleSelect">
                                        <option value="">Pilih Dokter & Jadwal</option>
                                        @foreach($schedules as $schedule)
                                        <option value="{{ $schedule->id }}"
                                            data-doctor="{{ $schedule->doctor->name ?? 'Unknown' }}"
                                            data-polyclinic="{{ $schedule->polyclinic ?? ($schedule->service->polyclinic ?? '-') }}"
                                            data-day="{{ $schedule->day }}"
                                            data-start="{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}"
                                            data-end="{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}"
                                            data-quota="{{ $schedule->quota }}"
                                            data-price="{{ optional($schedule->service)->price ?? 0 }}"
                                            {{ old('schedule_id', request('schedule')) == $schedule->id ? 'selected' : '' }}>
                                            {{ $schedule->doctor->name ?? 'Unknown' }} - {{ $schedule->polyclinic ?? ($schedule->service->polyclinic ?? '-') }} - {{ $schedule->day }}
                                            ({{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}-{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }})
                                        </option>


                                        @endforeach


                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Reservasi <span class="text-danger">*</span></label>
                                    <input type="date" name="reservation_date" class="form-control"
                                        min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                                        value="{{ old('reservation_date', date('Y-m-d')) }}" required>
                                    <small class="text-muted">Maksimal 30 hari ke depan</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jam Kunjungan <span class="text-danger">*</span></label>
                                    <select name="visit_time" class="form-select" required id="visitTimeSelect">
                                        <option value="">Pilih Jam</option>
                                    </select>
                                    <small class="text-muted">Sesuaikan dengan jadwal dokter</small>
                                </div>
                            </div>

                            <div id="scheduleInfo" class="mt-3" style="display: none;">
                                <div class=
                                   
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Step 2: Data Pasien -->
                        <div class="step-section" id="step2">
                            <h4 class="text-primary-green mb-4">
                                <span class="badge bg-primary-green rounded-circle me-2">2</span>
                                Data Pasien
                            </h4>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="patient_name" class="form-control"
                                        value="{{ old('patient_name') }}" required
                                        placeholder="Masukkan nama lengkap">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" class="form-control"
                                        value="{{ old('phone') }}" required
                                        placeholder="08xxxxxxxxxx">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" class="form-control"
                                        value="{{ old('birth_date') }}" required
                                        max="{{ date('Y-m-d') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Nomor Rekam Medis</label>
                                    <input type="text" name="medical_record" class="form-control"
                                        value="{{ old('medical_record') }}"
                                        placeholder="Jika sudah pernah berobat">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-control" required>
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="2" required placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>


                        <hr class="my-4">

                        <!-- Step 3: Konfirmasi -->
                        <div class="step-section" id="step3">
                            <h4 class="text-primary-green mb-4">
                                <span class="badge bg-primary-green rounded-circle me-2">3</span>
                                Konfirmasi Reservasi
                            </h4>

                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Penting!</h6>
                                <ul class="mb-0">
                                    <li>Pastikan data yang Anda masukkan sudah benar</li>
                                    <li>Datang 15 menit sebelum jadwal reservasi</li>
                                    <li>Bawa kartu identitas dan kartu BPJS (jika ada)</li>
                                    <li>Reservasi dapat dibatalkan maksimal 2 jam sebelum jadwal</li>
                                </ul>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                                <label class="form-check-label" for="agree">
                                    Saya menyetujui <a href="#" class="text-primary-green">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('user.schedules') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary-green btn-lg" id="submitBtn">
                                <i class="fas fa-check"></i> Buat Reservasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Load doctors when service is selected
    function loadDoctors() {
        const serviceSelect = document.querySelector('[name="service_id"]');
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const price = selectedOption.getAttribute('data-price');

        // Tampilkan harga di input
        document.getElementById('servicePrice').value = price ? 'Rp ' + parseInt(price).toLocaleString('id-ID') : '';
        document.getElementById('hiddenPrice').value = price ?? '';

        // Reset schedule info
        document.getElementById('scheduleInfo').style.display = 'none';
        document.getElementById('visitTimeSelect').innerHTML = '<option value="">Pilih Jam</option>';

        // Kalau ada schedule yang sudah dipilih, update info
        updateScheduleInfo();
    }

    // Update schedule information and available times
    function updateScheduleInfo() {
        const scheduleSelect = document.getElementById('scheduleSelect');
        const selectedOption = scheduleSelect.options[scheduleSelect.selectedIndex];
        const scheduleInfo = document.getElementById('scheduleInfo');
        const visitTimeSelect = document.getElementById('visitTimeSelect');

        if (!selectedOption || !selectedOption.value) {
            scheduleInfo.style.display = 'none';
            visitTimeSelect.innerHTML = '<option value="">Pilih Jam</option>';
            return;
        }

        // Ambil data dari option
        const doctor = selectedOption.dataset.doctor;
        const polyclinic = selectedOption.dataset.polyclinic;
        const day = selectedOption.dataset.day;
        const startTime = selectedOption.dataset.start;
        const endTime = selectedOption.dataset.end;
        const quota = selectedOption.dataset.quota;
        const price = selectedOption.dataset.price;

        // Tampilkan informasi jadwal + harga
       
        scheduleInfo.style.display = 'block';

        // Generate jam kunjungan
        generateTimeSlots(startTime, endTime);
    }

    // Generate available time slots
    function generateTimeSlots(startTime, endTime) {
        const visitTimeSelect = document.getElementById('visitTimeSelect');
        visitTimeSelect.innerHTML = '<option value="">Pilih Jam</option>';

        if (!startTime || !endTime) return;

        const start = new Date(`2000-01-01T${startTime}:00`);
        const end = new Date(`2000-01-01T${endTime}:00`);

        if (isNaN(start) || isNaN(end) || start >= end) return;

        const current = new Date(start);
        let safetyCounter = 0; // cegah infinite loop

        while (current < end) {
            const timeString = current.toTimeString().slice(0, 5);
            const option = document.createElement('option');
            option.value = timeString;
            option.textContent = timeString;
            visitTimeSelect.appendChild(option);

            current.setMinutes(current.getMinutes() + 30);

            if (++safetyCounter > 48) break; // maksimal 24 jam (48 slot)
        }
    }


    // Form validation
    document.getElementById('reservationForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        // Re-enable after 3 seconds if there's an error
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Buat Reservasi';
        }, 3000);
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const scheduleSelect = document.getElementById('scheduleSelect');
        const serviceSelect = document.querySelector('[name="service_id"]');

        if (scheduleSelect) {
            scheduleSelect.addEventListener('change', updateScheduleInfo);

            if (scheduleSelect.value) {
                updateScheduleInfo();
            }
        }

        if (serviceSelect) {
            serviceSelect.addEventListener('change', loadDoctors);
            loadDoctors(); // In case value is prefilled
        }
    });
</script>
@endsection