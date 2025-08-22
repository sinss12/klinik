<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Method untuk tampilan user
    public function index()
    {
        // Ambil semua layanan yang aktif untuk ditampilkan ke user
        $services = Service::active()->orderBy('name')->get();
        
        // Group services by category jika diperlukan
        $groupedServices = $services->groupBy('category');
        
        return view('services.index', compact('services', 'groupedServices'));
    }

    // Method untuk detail layanan (user)
    public function show($id)
    {
        $service = Service::active()->findOrFail($id);
        return view('services.show', compact('service'));
    }

    // Method untuk pencarian layanan (user)
    public function search(Request $request)
    {
        $query = Service::active();
        
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        $services = $query->orderBy('name')->get();
        $groupedServices = $services->groupBy('category');
        
        return view('services.index', compact('services', 'groupedServices'));
    }
}