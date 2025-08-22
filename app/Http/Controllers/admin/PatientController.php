<?php

namespace App\Http\Controllers\admin;

use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

// app/Http/Controllers/PatientController.php
class PatientController extends Controller
{
    public function index(Request $request)
{
    $query = Patient::query();

    // Cari berdasarkan nama, kode RM, atau HP
    if ($request->filled('keyword')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
              ->orWhere('code', 'like', '%' . $request->keyword . '%')
              ->orWhere('phone', 'like', '%' . $request->keyword . '%');
        });
    }

    // Filter status
    if ($request->filled('status') && $request->status !== 'Semua') {
        $query->where('status', $request->status);
    }

    // Filter jenis kelamin
    if ($request->filled('gender') && $request->gender !== 'Semua') {
        $query->where('gender', $request->gender);
    }

    $patients = $query->latest()->paginate(10);

    return view('admin.patients.index', compact('patients'));
}


    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'gender' => 'required',
            'birthdate' => 'required|date',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $lastPatient = Patient::latest()->first();
        $nextNumber = $lastPatient ? (int)substr($lastPatient->code, 2) + 1 : 1;
        $code = 'RM' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

       Patient::create([
    ...$validated,
    'code' => $code,
    'visits' => 1 // langsung mulai dari 1 kunjungan
]);


        return redirect()->route('admin.patients.index')->with('success', 'Pasien berhasil ditambahkan');
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required',
            'gender' => 'required',
            'birthdate' => 'required|date',
            'phone' => 'required',
            'address' => 'required',
            'status' => 'required'
        ]);

        $patient->update($validated);

        return redirect()->route('admin.patients.index')->with('success', 'Data pasien diperbarui');
    }

    public function show(Patient $patient)
    {
        return view('admin.patients.show', compact('patient'));
    }



    public function print(Patient $patient)
    {
        $pdf = Pdf::loadView('admin.patients.pdf', compact('patient'));
        return $pdf->download('Pasien_' . $patient->code . '.pdf');
    }


    public function destroy(Patient $patient)
    {
        $patient->delete();
        return back()->with('success', 'Data pasien dihapus');
    }
}
