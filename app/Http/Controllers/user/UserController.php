<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Schedule;
use App\Models\Reservation;
use App\Models\User;
use App\Models\ReservationDetail;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    private $dayMap = [
        'Senin' => 'Monday',
        'Selasa' => 'Tuesday',
        'Rabu' => 'Wednesday',
        'Kamis' => 'Thursday',
        'Jumat' => 'Friday',
        'Sabtu' => 'Saturday',
        'Minggu' => 'Sunday',
    ];

    public function home()
    {
        $featured_services = Service::where('status', 'Aktif')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('user.home', compact('featured_services'));
    }

    public function services(Request $request)
    {
        $query = Service::where('status', 'Aktif');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $services = $query->paginate(9);

        return view('user.services', compact('services'));
    }

    public function schedules(Request $request)
    {
        $query = Schedule::with('doctor')
            ->where('status', 'Aktif');

        if ($request->doctor) {
            $query->whereHas('doctor', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->doctor . '%');
            });
        }

        if ($request->day) {
            $query->where('day', $request->day);
        }

        if ($request->polyclinic) {
            $query->where('polyclinic', 'like', '%' . $request->polyclinic . '%');
        }

        $schedules = $query->get();

        return view('user.schedules', compact('schedules'));
    }

    public function createReservation()
    {
        $services = Service::where('status', 'Aktif')->get();
        $schedules = Schedule::with('doctor')->where('status', 'Aktif')->get();
        

        return view('user.reservations.create', compact('services', 'schedules'));
    }

    public function storeReservation(Request $request)
{
    $request->validate([
        'service_id'     => 'required|exists:services,id',
        'schedule_id'    => 'required|exists:schedules,id',
        'patient_name'   => 'required|string|max:255',
        'gender'         => 'required|string', // tambahin di form user
        'phone'          => 'required|string|max:20',
        'birth_date'     => 'required|date',
        'address'        => 'required|string', // tambahin di form user
        'medical_record' => 'nullable|string|max:50',
        'complaint'      => 'nullable|string|max:500'
    ]);

    $schedule = Schedule::with('doctor')->findOrFail($request->schedule_id);
    $service  = Service::findOrFail($request->service_id);

    // --- 1. Cek/buat pasien ---
  // --- 1. Cek/buat pasien ---
$patient = Patient::where('phone', $request->phone)->first();
if (!$patient) {
    $lastPatient = Patient::latest()->first();
    $nextNumber  = $lastPatient ? (int)substr($lastPatient->code, 2) + 1 : 1;
    $code        = 'RM' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

    $patient = Patient::create([
        'name'      => $request->patient_name,
        'gender'    => $request->gender,
        'birthdate' => $request->birth_date,
        'phone'     => $request->phone,
        'address'   => $request->address,
        'code'      => $code,
        'status'    => 'Aktif',
        'visits'    => 1 // 🆕 tambah visits pertama kali
    ]);
} else {
    // Kalau pasien sudah ada, tambahkan jumlah kunjungan
    $patient->increment('visits');
}


    // --- 2. Generate booking code ---
    $booking_code = $this->generateUniqueBookingCode();

    // --- 3. Tentukan tanggal reservasi ---
    $englishDay = $this->dayMap[$schedule->day] ?? null;
    if (!$englishDay) {
        abort(500, 'Hari tidak valid untuk penjadwalan');
    }   
    $reservationDate = Carbon::now()->next($englishDay)->format('Y-m-d');

    // --- 4. Buat reservasi ---
    $reservation = Reservation::create([
    'code'         => $booking_code,
    'patient_id'   => $patient->id,
    'patient_name' => $request->patient_name,
    'phone'        => $request->phone,
    'birth_date'   => $request->birth_date,
    'medical_record'=> $request->medical_record,
    'complaint'    => $request->complaint,
    'doctor_id'    => $schedule->doctor_id,
    'polyclinic'   => $service->id, // 🔥 simpan id service, bukan nama
    'schedule'     => $reservationDate . ' ' . $schedule->start_time,
    'price'        => $service->price,
    'status'       => 'Menunggu',
    'service_id'   => $service->id
]);


    // --- 5. Kirim notifikasi ---
    try {
        $this->sendFonnteNotification($reservation, 'confirm');
    } catch (\Exception $e) {
        Log::error('Gagal kirim Fonnte konfirmasi: ' . $e->getMessage());
    }

    return redirect()->route('user.reservations.success', $reservation->code)
        ->with('success', 'Reservasi berhasil dibuat dan data pasien tersimpan.');
}

    public function checkReservation()
    {
        return view('user.reservations.check');
    }

    public function getReservationStatus(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string'
        ]);

        $reservation = Reservation::with('doctor')
            ->where('code', $request->booking_code)
            ->first();

        return view('user.reservations.check', compact('reservation'));
    }

    public function getSchedulesByService($serviceId)
    {
        $schedules = Schedule::with(['doctor', 'service'])  
            ->where('status', 'Aktif')
            ->get();

        return response()->json(['schedules' => $schedules]);
    }

    public function getScheduleInfo($scheduleId)
    {
        $schedule = Schedule::with('doctor')->find($scheduleId);

        // Mapping hari ke bahasa Inggris
        $englishDay = $this->dayMap[$schedule->day] ?? null;
        if (!$englishDay) {
            return response()->json(['error' => 'Hari tidak valid untuk penjadwalan'], 500);
        }

        // Calculate remaining quota
        $today = Carbon::now()->next($englishDay);
        $reservations_count = Reservation::where('doctor_id', $schedule->doctor_id)
            ->whereDate('schedule', $today)
            ->where('status', '!=', 'Dibatalkan')
            ->count();

        $remaining_quota = $schedule->quota - $reservations_count;

        return response()->json([
            'doctor' => $schedule->doctor,
            'polyclinic' => $schedule->polyclinic,
            'day' => $schedule->day,
            'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
            'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
            'quota' => $schedule->quota,
            'remaining_quota' => max(0, $remaining_quota)
        ]);
    }

    public function cancelReservation($code)
    {
        $reservation = Reservation::where('code', $code)->first();

        if (!$reservation) {
            return response()->json(['success' => false, 'message' => 'Reservasi tidak ditemukan']);
        }

        if ($reservation->status !== 'Terkonfirmasi') {
            return response()->json(['success' => false, 'message' => 'Reservasi tidak dapat dibatalkan']);
        }

        // Check if cancellation is allowed (2 hours before schedule)
        $schedule_time = Carbon::parse($reservation->schedule);
        if (Carbon::now()->diffInHours($schedule_time) < 2) {
            return response()->json(['success' => false, 'message' => 'Reservasi hanya dapat dibatalkan minimal 2 jam sebelum jadwal']);
        }

        $reservation->update(['status' => 'Dibatalkan']);

        return response()->json(['success' => true, 'message' => 'Reservasi berhasil dibatalkan']);
    }
    public function reservationSuccess($code)
    {
        $reservation = Reservation::with('doctor', 'service')->where('code', $code)->firstOrFail();

        return view('user.reservations.success', compact('reservation'));
    }

    /**
 * Generate booking code yang pasti unik dengan prefix KS{YEAR} + 6 digit incremental
 */
private function generateUniqueBookingCode()
{
    $base = 'KS' . date('Y');

    do {
        // hitung existing untuk tahun ini -> buat nomor berikutnya
        $next = Reservation::where('code', 'like', $base . '%')->count() + 1;
        $code = $base . str_pad($next, 6, '0', STR_PAD_LEFT);

        // kalau kebetulan sudah ada (race condition) loop lagi
    } while (Reservation::where('code', $code)->exists());

    return $code;
}

/**
 * Kirim notifikasi ke Fonnte (konfirmasi / reminder)
 * - Pastikan FONNTE_API_KEY ada di .env
 */
private function sendFonnteNotification(Reservation $reservation, $type = 'confirm')
{
    // Siapkan pesan sesuai jenis
    if ($type === 'confirm') {
        $message = "*Konfirmasi Reservasi*\n"
            . "Kode Booking: {$reservation->code}\n"
            . "Nama: {$reservation->patient_name}\n"
            . "Dokter: " . ($reservation->doctor->name ?? '-') . "\n"
            . "Poliklinik: {$reservation->polyclinic}\n"
            . "Jadwal: " . Carbon::parse($reservation->schedule)->format('d M Y, H:i') . "\n\n"
            . "Harap datang 15 menit lebih awal. Terima kasih.";
    } else { // 'reminder'
        $message = "*Pengingat Reservasi*\n"
            . "Kode Booking: {$reservation->code}\n"
            . "Nama: {$reservation->patient_name}\n"
            . "Dokter: " . ($reservation->doctor->name ?? '-') . "\n"
            . "Jadwal: " . Carbon::parse($reservation->schedule)->format('d M Y, H:i') . "\n\n"
            . "Mohon datang tepat waktu.";
    }

    // Panggil API Fonnte (form params)
    $resp = Http::withHeaders([
        'Authorization' => env('FONNTE_API_KEY')
    ])->asForm()->post('https://api.fonnte.com/send', [
        'target' => $reservation->phone,
        'message' => $message,
        'countryCode' => '62'
    ]);

    if ($resp->failed()) {
        Log::error('Fonnte error: ' . $resp->body());
    }

    return $resp->json();
}

}
