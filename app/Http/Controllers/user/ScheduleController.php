<?php
// app/Http/Controllers/User/ScheduleController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
   public function index()
{
    // Ambil semua jadwal aktif dengan data dokter
    $schedules = Schedule::with('doctor')
        ->where('status', 'Aktif')
        ->orderBy('day')
        ->orderBy('start_time')
        ->get();

    // Kelompokkan jadwal berdasarkan nama hari
    $schedules_by_day = [];
    foreach ($schedules as $schedule) {
        $schedules_by_day[$schedule->day][] = $schedule;
    }

    return view('user.schedule', compact('schedules_by_day'));
}


    public function getDoctorSchedule($doctorId)
    {
        // API endpoint untuk mendapatkan jadwal dokter tertentu
        $doctor = Doctor::with(['schedules' => function($query) {
            $query->where('status', 'Aktif')
                  ->orderBy('day')
                  ->orderBy('start_time');
        }])->findOrFail($doctorId);

        return response()->json([
            'doctor' => $doctor,
            'schedules' => $doctor->schedules
        ]);
    }

    public function getSchedulesByDay($day)
    {
        // API endpoint untuk mendapatkan jadwal berdasarkan hari
        $schedules = Schedule::with('doctor')
                            ->where('day', $day)
                            ->where('status', 'Aktif')
                            ->orderBy('start_time')
                            ->get();

        return response()->json($schedules);
    }
}