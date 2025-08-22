<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    // TAMPILAN LIST DOKTER
    public function index()
    {
        $doctors = Doctor::all();
        return view('admin.doctors.index', compact('doctors'));
    }

    // FORM CREATE
    public function create()
    {
        $specializations = ['Dokter Umum', 'Dokter Gigi', 'Dokter Anak', 'Dokter THT'];
        return view('admin.doctors.create', compact('specializations'));
    }

    // SIMPAN DOKTER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'specialization' => 'required|string',
            'phone'          => 'required|string',
            'email'          => 'required|email|unique:doctors,email',
            'status'         => 'required|in:Aktif,Tidak Aktif,Cuti',
            'schedule_day'   => 'nullable|string',
            'schedule_time'  => 'nullable|string',
        ]);

        // Generate STR otomatis
        $str_number = 'STR' . strtoupper(Str::random(6));

        $schedule = null;
        if ($request->schedule_day && $request->schedule_time) {
            $schedule = $request->schedule_day . ': ' . $request->schedule_time;
        }

        Doctor::create([
            'str_number'     => $str_number,
            'name'           => $request->name,
            'specialization' => $request->specialization,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'status'         => $request->status,
            'schedule'       => $schedule,
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        $specializations = ['Dokter Umum', 'Dokter Gigi', 'Dokter Anak', 'Dokter Jantung', 'Dokter Mata', 'Dokter Kandungan'];
        return view('admin.doctors.edit', compact('doctor', 'specializations'));
    }

    // UPDATE DATA DOKTER
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'name'           => 'required|string|max:100',
            'specialization' => 'required|string',
            'phone'          => 'required|string',
            'email'          => 'required|email|unique:doctors,email,' . $doctor->id,
            'status'         => 'required|in:Aktif,Tidak Aktif,Cuti',
            'schedule_day'   => 'nullable|string',
            'schedule_time'  => 'nullable|string',
        ]);

        $schedule = null;
        if ($request->schedule_day && $request->schedule_time) {
            $schedule = $request->schedule_day . ': ' . $request->schedule_time;
        }

        $doctor->update([
            'name'           => $request->name,
            'specialization' => $request->specialization,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'status'         => $request->status,
            'schedule'       => $schedule,
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    // HAPUS DOKTER
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil dihapus.');
    }

    // TAMPILKAN DETAIL DOKTER
    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctors.show', compact('doctor'));
    }

    // FORM JADWAL DOKTER
    public function schedule($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctors.schedule', compact('doctor'));
    }

    // UPDATE JADWAL DOKTER
    public function updateSchedule(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'schedule_day'  => 'required|string',
            'schedule_time' => 'required|string',
        ]);

        $schedule = $request->schedule_day . ': ' . $request->schedule_time;

        $doctor->update([
            'schedule' => $schedule
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Jadwal dokter berhasil diperbarui.');
    }
}
