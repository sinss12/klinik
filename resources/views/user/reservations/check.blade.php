@extends('layouts.user')

@section('title', 'Cek Status Reservasi - Klinik Sehat')

@section('content')
<div class="bg-primary-green text-white py-5">
    <div class="container">
        <h1 class="display-5 fw-bold">Cek Status Reservasi</h1>
        <p class="lead">Masukkan kode booking untuk melihat status reservasi Anda</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <form action="{{ route('user.reservations.status') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Kode Booking</label>
                            <input type="text" name="booking_code" class="form-control form-control-lg text-center" 
                                   placeholder="Masukkan kode booking" required style="letter-spacing: 2px;">
                            <small class="text-muted">Contoh: KS2025010001</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-green btn-lg w-100">
                            <i class="fas fa-search"></i> Cek Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @if(isset($reservation))
    <div class="row justify-content-center mt-5">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary-green text-white">
                    <h5 class="mb-0">Detail Reservasi</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Kode Booking:</strong></td>
                                    <td>{{ $reservation->code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($reservation->status === 'Terkonfirmasi')
                                            <span class="badge bg-success fs-6">{{ $reservation->status }}</span>
                                        @elseif($reservation->status === 'Menunggu')
                                            <span class="badge bg-warning text-dark fs-6">{{ $reservation->status }}</span>
                                        @elseif($reservation->status === 'Dibatalkan')
                                            <span class="badge bg-danger fs-6">{{ $reservation->status }}</span>
                                        @else
                                            <span class="badge bg-secondary fs-6">{{ $reservation->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Pasien:</strong></td>
                                    <td>{{ $reservation->patient_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. HP:</strong></td>
                                    <td>{{ $reservation->phone }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Dokter:</strong></td>
                                    <td>{{ $reservation->doctor->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Poliklinik:</strong></td>
                                    <td>{{ $reservation->service->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Harga Layanan:</strong></td>
                                    <td> Rp.{{ number_format($reservation->price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jadwal:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($reservation->schedule)->format('d M Y, H:i') }}</td>
                                </tr>
                              
                            </table>
                        </div>
                    </div>
                    
                    @if($reservation->status === 'Terkonfirmasi')
                    <div class="alert alert-success mt-3">
                        <h6><i class="fas fa-check-circle"></i> Reservasi Terkonfirmasi</h6>
                        <p class="mb-0">Silakan datang 15 menit sebelum jadwal. Bawa kartu identitas dan kartu BPJS (jika ada).</p>
                    </div>
                    @elseif($reservation->status === 'Menunggu')
                    <div class="alert alert-warning mt-3">
                        <h6><i class="fas fa-clock"></i> Menunggu Konfirmasi</h6>
                        <p class="mb-0">Reservasi Anda sedang diproses. Kami akan mengirimkan konfirmasi via WhatsApp.</p>
                    </div>
                    @endif
                    
                    <div class="text-center mt-4">
                        <a href="https://wa.me/62895385710207?text=Halo%20Klinik%20Sehat,%20saya%20ingin%20bertanya%20tentang%20reservasi%20{{ $reservation->code }}" 
                           class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                        </a>
                        
                        @if($reservation->status === 'Terkonfirmasi')
                        <button class="btn btn-outline-danger ms-2" onclick="cancelReservation('{{ $reservation->code }}')">
                            <i class="fas fa-times"></i> Batalkan Reservasi
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function cancelReservation(code) {
    if(confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')) {
        fetch(`/user/reservations/cancel/${code}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Reservasi berhasil dibatalkan');
                location.reload();
            } else {
                alert('Gagal membatalkan reservasi');
            }
        });
    }
}
</script>
@endsection