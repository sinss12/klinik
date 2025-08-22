        @extends('layouts.user')
        @section('title', 'Reservasi')
        @section('content')
        <!-- Reservasi -->
        <div id="reservation" class="page">
            <div class="page-header">
                <h2>Buat Reservasi</h2>
                <p>Isi form berikut untuk membuat jadwal konsultasi dengan dokter</p>
            </div>

            <div class="form-container">
                <form id="reservationForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="poli">Pilih Poli/Spesialisasi *</label>
                            <select id="poli" required onchange="updateDoctorList()">
                                <option value="">-- Pilih Poli --</option>
                                <option value="umum">Poli Umum</option>
                                <option value="gigi">Poli Gigi</option>
                                <option value="anak">Poli Anak</option>
                                <option value="jantung">Poli Jantung</option>
                                <option value="mata">Poli Mata</option>
                                <option value="kandungan">Poli Kandungan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="dokter">Pilih Dokter *</label>
                            <select id="dokter" required onchange="updateSchedule()">
                                <option value="">-- Pilih Dokter --</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal">Tanggal Reservasi *</label>
                            <input type="date" id="tanggal" required onchange="updateTimeSlots()">
                        </div>
                        <div class="form-group">
                            <label>Jam Tersedia *</label>
                            <div id="timeSlots" class="available-slots">
                                <p style="color: #999; text-align: center;">Pilih poli, dokter, dan tanggal terlebih dahulu</p>
                            </div>
                        </div>
                    </div>

                    <hr style="margin: 2rem 0; border: 1px solid #eee;">

                    <h3 style="margin-bottom: 1rem; color: #333;">Informasi Pasien</h3>
                    
                    <div class="form-group">
                        <label for="namaLengkap">Nama Lengkap *</label>
                        <input type="text" id="namaLengkap" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nomorHP">Nomor HP *</label>
                            <input type="tel" id="nomorHP" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="tanggalLahir">Tanggal Lahir *</label>
                            <input type="date" id="tanggalLahir" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="rekamMedis">Nomor Rekam Medis (Jika ada)</label>
                        <input type="text" id="rekamMedis" placeholder="Kosongkan jika pasien baru">
                    </div>

                    <div class="form-group">
                        <label for="keluhan">Keluhan Singkat (Opsional)</label>
                        <textarea id="keluhan" rows="3" placeholder="Deskripsikan keluhan Anda secara singkat"></textarea>
                    </div>

                    <div class="loading" id="loadingSubmit">
                        <div class="spinner"></div>
                        <p>Memproses reservasi...</p>
                    </div>

                    <button type="submit" class="cta-button" style="width: 100%; margin-top: 1rem;">
                        <i class="fas fa-calendar-check"></i> Buat Reservasi
                    </button>
                </form>
            </div>
        </div>
        @endsection
