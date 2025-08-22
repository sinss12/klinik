<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Doctor;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::latest()->paginate(10);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $doctors = Doctor::all();
        $polyclinic = ['Umum', 'Gigi', 'Anak', 'Jantung' , 'Mata' , 'Kandungan'];
        return view('admin.schedules.create', compact('doctors', 'polyclinic'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'polyclinic' => 'required|string',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti',
        ]);

        Schedule::create($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $schedule = Schedule::with('doctor')->findOrFail($id);
        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $doctors = Doctor::all();
        $polyclinic = ['Umum', 'Gigi', 'Anak', 'Jantung' , 'Mata' , 'Kandungan'];
        return view('admin.schedules.edit', compact('schedule', 'doctors', 'polyclinic'));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'polyclinic' => 'required|string',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti',
        ]);

        $schedule->update($request->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
