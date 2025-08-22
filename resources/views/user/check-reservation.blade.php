        @extends('layouts.user')
        @section('title', 'Cek Status Reservasi')

        @section('content')
        <!-- Cek Status -->
        <div id="check" class="page">
            <div class="page-header">
                <h2>Cek Status Reservasi</h2>
                <p>Masukkan kode booking untuk melihat status reservasi Anda</p>
            </div>

            <div class="form-container">
                <form id="checkForm">
                    <div class="form-group">
                        <label for="kodebooking">Kode Booking</label>
                        <input type="text" id="kodebooking" required placeholder="Masukkan kode booking (contoh: RSV-240728-001)" style="text-transform: uppercase;">
                    </div>
                    
                    <button type="submit" class="cta-button" style="width: 100%;">
                        <i class="fas fa-search"></i> Cek Status
                    </button>
                </form>

                <div id="statusResult" style="display: none; margin-top: 2rem; padding: 2rem; background: rgba(40, 167, 69, 0.1); border-radius: 10px; border-left: 5px solid #28a745;">
                    <h3 style="color: #28a745; margin-bottom: 1rem;">
                        <i class="fas fa-check-circle"></i> Status Reservasi
                    </h3>
                    <div id="reservationDetails"></div>
                </div>
            </div>
        </div>
    </main>

    @endsection
