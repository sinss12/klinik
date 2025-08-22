<?php

namespace App\Http\Controllers\AdminDoctor;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
   public function index(Request $request)
    {
        $reservations = Reservation::with('doctor')->latest()->get();
        return view('admin_doctor.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $doctors = Doctor::all();
        return view('admin_doctor.reservations.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'phone' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic' => 'required',
            'reservation_datetime' => 'required|date',
            'price' => 'required|numeric',
        ]);

        $kodeBooking = 'KS' . strtoupper(Str::random(6));

        $reservation = Reservation::create([
            'code' => $kodeBooking,
            'patient_name' => $request->patient_name,
            'phone' => $request->phone,
            'doctor_id' => $request->doctor_id,
            'polyclinic' => $request->polyclinic,
            'reservation_datetime' => $request->reservation_datetime,
            'price' => $request->price,
            'status' => 'menunggu',
        ]);

        // Kirim WhatsApp setelah reservasi dibuat
        $this->sendWhatsappNotification($reservation);

        return redirect()->route('admin_doctor.reservations.index')->with('success', 'Reservasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        $doctors = Doctor::all();
        return view('admin_doctor.reservations.edit', compact('reservation', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_name' => 'required',
            'phone' => 'required',
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic' => 'required',
            'reservation_datetime' => 'required|date',
            'status' => 'required|in:menunggu,selesai,dibatalkan',
            'price' => 'nullable|integer|min:0',
        ]);

        $reservation = Reservation::findOrFail($id);

        $reservation->update([
            'patient_name' => $request->patient_name,
            'phone' => $request->phone,
            'doctor_id' => $request->doctor_id,
            'polyclinic' => $request->polyclinic,
            'reservation_datetime' => $request->reservation_datetime,
            'status' => $request->status,
            'price' => $request->price,
        ]);

        return redirect()->route('admin_doctor.reservations.index')->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function check($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Contoh logika update status jadi "dikonfirmasi"
        $reservation->status = 'dikonfirmasi';
        $reservation->save();

        return redirect()->route('admin_doctor.reservations.index')->with('success', 'Reservasi berhasil dikonfirmasi.');
    }


    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return back()->with('success', 'Reservasi berhasil dihapus.');
    }

    // Tambahkan di dalam class ReservationController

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
🏥 Poliklinik: {$reservation->polyclinic}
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
🏥 Poliklinik: {$reservation->polyclinic}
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
