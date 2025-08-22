<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Reservation;
use App\Models\Patient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Nanti bisa dimasukkan data statistik ke sini
        $totalreservations = Reservation::count();
        $totalpatients = Patient::count();
        $totaldoctors = Doctor::count();
        $totalpendapatan = Reservation::sum('price');
        return view('admin.dashboard', compact('totalreservations' , 'totalpatients' , 'totaldoctors' , 'totalpendapatan'));
    }
}
