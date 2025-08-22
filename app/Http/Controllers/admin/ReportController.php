<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        // Data dummy (bisa diganti dengan query reservasi)
        $reports = [
            [
                'tanggal' => '30 Jul 2025',
                'poliklinik' => 'Umum',
                'dokter' => 'Dr. Sarah Wijaya',
                'total_reservasi' => 15,
                'hadir' => 13,
                'batal' => 1,
                'tidak_hadir' => 1,
                'pendapatan' => 650000,
            ],
            [
                'tanggal' => '30 Jul 2025',
                'poliklinik' => 'Gigi',
                'dokter' => 'Dr. Budi Santoso',
                'total_reservasi' => 12,
                'hadir' => 10,
                'batal' => 2,
                'tidak_hadir' => 0,
                'pendapatan' => 750000,
            ],
            // dst
        ];

        return view('admin.reports.index', compact('reports'));
    }
}
