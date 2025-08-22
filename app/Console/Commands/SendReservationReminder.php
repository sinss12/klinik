<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendReservationReminders extends Command
{
    protected $signature = 'reservations:send-reminders {--test-phone=}';
    protected $description = 'Kirim pengingat reservasi H-1 via Fonnte. Gunakan --test-phone=62xxxx untuk testing.';

    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        $reservations = Reservation::with('doctor')
            ->whereDate('schedule', $tomorrow)
            ->where('status', 'Terkonfirmasi')
            ->get();

        if ($this->option('test-phone')) {
            $this->info('Mode TEST: kirim pesan ke ' . $this->option('test-phone'));
            // ambil 1 sample reservation (jika ada)
            $sample = $reservations->first();
            if (!$sample) {
                $this->warn('Tidak ada reservasi untuk tanggal besok (sample tidak ditemukan).');
                return 0;
            }
            $sample->phone = $this->option('test-phone');
            $this->sendMsg($sample);
            $this->info('Test message sent.');
            return 0;
        }

        foreach ($reservations as $res) {
            $this->sendMsg($res);
            $this->info("Reminder dikirim: {$res->code} -> {$res->phone}");
        }

        $this->info('Selesai.');
        return 0;
    }

    protected function sendMsg($reservation)
    {
        $message = "*Pengingat Reservasi*\n"
            . "Kode Booking: {$reservation->code}\n"
            . "Nama: {$reservation->patient_name}\n"
            . "Dokter: " . ($reservation->doctor->name ?? '-') . "\n"
            . "Jadwal: " . Carbon::parse($reservation->schedule)->format('d M Y, H:i') . "\n\n"
            . "Mohon hadir tepat waktu.";

        $resp = Http::withHeaders([
            'Authorization' => env('qAAzS82ZQRkf8miBqZWt')
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $reservation->phone,
            'message' => $message,
            'countryCode' => '62'
        ]);

        if ($resp->failed()) {
            Log::error('Fonnte reminder failed for '.$reservation->code.': '.$resp->body());
        }
    }
}
