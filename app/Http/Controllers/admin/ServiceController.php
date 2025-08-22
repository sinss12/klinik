<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    // Tampilkan daftar layanan (admin)
    public function index(Request $request)
    {
        $query = Service::query();

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('code', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $services = $query->orderBy('name')->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    // Tampilkan form tambah layanan
    public function create()
    {
        $categories = ['Poliklinik', 'Pemeriksaan', 'Tindakan', 'Konsultasi'];
        $icons = [
            'fas fa-stethoscope' => 'Poli Umum',
            'fas fa-tooth' => 'Poli Gigi',
            'fas fa-baby' => 'Poli Anak',
            'fas fa-heart' => 'Poli Jantung',
            'fas fa-eye' => 'Poli Mata',
            'fas fa-female' => 'Poli Kandungan',
            'fas fa-x-ray' => 'Radiologi',
            'fas fa-flask' => 'Laboratorium'
        ];

        $doctors = Doctor::all();
        $services = Service::all(); // tambahkan ini
        return view('admin.services.create', compact('doctors', 'services'));
    }

    // Simpan layanan baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
        ]);

        $service = new Service();
        $service->code = 'SRV' . now()->format('YmdHis'); // atau random code
        $service->name = $request->name;
        $service->category = $request->category;
        $service->description = $request->description;
        $service->price = $request->price;
        $service->duration = $request->duration;
        $service->status = 'Aktif'; // default status

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }


    // Tampilkan detail layanan
    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.show', compact('service'));
    }

    // Tampilkan form edit layanan
    public function edit(Service $service)
    {
        $categories = ['Poliklinik', 'Pemeriksaan', 'Tindakan', 'Konsultasi'];
        $icons = [
            'fas fa-stethoscope' => 'Poli Umum',
            'fas fa-tooth' => 'Poli Gigi',
            'fas fa-baby' => 'Poli Anak',
            'fas fa-heart' => 'Poli Jantung',
            'fas fa-eye' => 'Poli Mata',
            'fas fa-female' => 'Poli Kandungan',
            'fas fa-x-ray' => 'Radiologi',
            'fas fa-flask' => 'Laboratorium'
        ];

        return view('admin.services.edit', compact('service', 'categories', 'icons'));
    }

    // Update layanan
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique('services')->ignore($service->id)],
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'status' => 'required|in:Aktif,Tidak Aktif',
            'icon' => 'required|string|max:100',
            'features' => 'array',
            'features.*' => 'string|max:255'
        ]);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Hapus layanan
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }
}
