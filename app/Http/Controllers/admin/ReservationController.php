<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
       $reservations = Reservation::with('doctor')->latest()->paginate(10);
        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $doctors = Doctor::all();
        $services = Service::all(); // ambil semua layanan
        return view('admin.reservations.create', compact('doctors', 'services'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'phone' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic' => 'required|exists:services,id',
            'reservation_datetime' => 'required|date',
        ]);

        $booking_code = 'KS' . date('Y') . str_pad(Reservation::count() + 1, 6, '0', STR_PAD_LEFT);
        // Pastikan kode unik (jangan ubah baris generator di atas, ini cuma pengecekan tambahan)
        if (Reservation::where('code', $booking_code)->exists()) {
            // jika sudah ada, generate yang pasti unik
            $booking_code = $this->generateUniqueBookingCode();
        }

        // Ambil harga dari tabel services
        $service = Service::find($request->polyclinic);
        $price = $service ? $service->price : 0;

        $reservation = Reservation::create([
            'code' => $booking_code,
            'patient_name' => $request->patient_name,
            'phone' => $request->phone, 
            'doctor_id' => $request->doctor_id,
            'polyclinic' => $request->polyclinic,
            'reservation_datetime' => $request->reservation_datetime,
            'price' => $service->price,
            'status' => 'menunggu',
        ]);

        $this->sendWhatsappNotification($reservation);

        return redirect()->route('admin.reservations.index')->with('success', 'Reservasi berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $reservation = Reservation::with(['doctor', 'service'])->findOrFail($id);
        $doctors = Doctor::all();
        $services = Service::all();

        return view('admin.reservations.edit', compact('reservation', 'doctors', 'services'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_name' => 'required',
            'phone' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic' => 'required|exists:services,id',
            'reservation_datetime' => 'required|date',
        ]);

        $reservation = Reservation::findOrFail($id);

        // Kalau poli diubah, ambil harga baru. Kalau nggak, pakai harga lama.
        if ($request->polyclinic != $reservation->polyclinic) {
            $service = Service::find($request->polyclinic);
            $price = $service ? $service->price : $reservation->price;
        } else {
            $price = $reservation->price;
        }

        $reservation->update([
            'patient_name' => $request->patient_name,
            'phone' => $request->phone,
            'doctor_id' => $request->doctor_id,
            'polyclinic' => $request->polyclinic,
            'reservation_datetime' => $request->reservation_datetime,
            'price' => $price,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil diperbarui.');
    }



    public function check($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Contoh logika update status jadi "dikonfirmasi"
        $reservation->status = 'dikonfirmasi';
        $reservation->save();

        return redirect()->route('admin.reservations.index')->with('success', 'Reservasi berhasil dikonfirmasi.');
    }


    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return back()->with('success', 'Reservasi berhasil dihapus.');
    }

    // Tambahkan di dalam class ReservationController

private function generateUniqueBookingCode()
{
    // Ambil kode terakhir di DB
    $lastReservation = Reservation::orderBy('id', 'desc')->first();

    if ($lastReservation && preg_match('/KS(\d{4})(\d+)/', $lastReservation->code, $matches)) {
        // Ambil angka urut terakhir
        $lastNumber = (int) $matches[2];
        $nextNumber = $lastNumber + 1;
    } else {
        // Kalau belum ada data sama sekali
        $nextNumber = 1;
    }

    // Format: KS + Tahun + Nomor 6 digit
    return 'KS' . date('Y') . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
}


    private function formatPhoneNumber($phone)
    {
        // Hilangkan semua karakter non-digit
        $phone = preg_replace('/\D/', '', $phone);

        // Kalau sudah diawali 62 → langsung return
        if (substr($phone, 0, 2) === '62') {
            return $phone;
        }

        // Kalau diawali 0 → ganti dengan 62
        if (substr($phone, 0, 1) === '0') {
            return '62' . substr($phone, 1);
        }

        // Default: return apa adanya
        return $phone;
    }


    // Fungsi kirim WhatsApp pakai Fonnte
    private function sendWhatsappNotification($reservation)
    {
        $targetNumber = $this->formatPhoneNumber($reservation->phone);

        $message = "Halo *{$reservation->patient_name}*, reservasi Anda berhasil.

📅 Tanggal: {$reservation->reservation_datetime}
👨‍⚕️ Dokter: {$reservation->doctor->name}
🏥 Poliklinik: {$reservation->service->name}
🔖 Kode Booking: *{$reservation->code}*

Silakan datang sesuai jadwal. Terima kasih.";

        $client = new Client();
        try {
            $client->request('POST', 'https://api.fonnte.com/send', [
                'verify' => false, // 🚨 hanya untuk development
                'headers' => [
                    'Authorization' => 'qAAzS82ZQRkf8miBqZWt',
                ],
                'form_params' => [
                    'target' => $targetNumber,
                    'message' => $message
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal kirim WhatsApp: ' . $e->getMessage());
        }
    }



    public function sendReminder($id)
    {
        $reservation = Reservation::findOrFail($id);
        $targetNumber = $this->formatPhoneNumber($reservation->phone);

        $message = "Halo *{$reservation->patient_name}*, ini adalah pengingat reservasi Anda di Klinik Sehat.

📅 Tanggal: {$reservation->reservation_datetime}
👨‍⚕️ Dokter: {$reservation->doctor->name}
🏥 Poliklinik: {$reservation->service->name}
🔖 Kode Booking: *{$reservation->code}*

Silakan datang sesuai jadwal. Terima kasih.";

        $client = new Client();
        try {
            $client->request('POST', 'https://api.fonnte.com/send', [
                'verify' => false, // 🚨 hanya untuk development
                'headers' => [
                    'Authorization' => 'qAAzS82ZQRkf8miBqZWt',
                ],
                'form_params' => [
                    'target' => $targetNumber,
                    'message' => $message
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal kirim WhatsApp reminder: ' . $e->getMessage());
        }

        return back()->with('success', 'Reminder berhasil dikirim.');
    }
}
