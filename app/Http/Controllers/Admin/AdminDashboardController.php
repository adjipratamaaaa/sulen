<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalWarga = User::warga()->count();
        $totalSurat = Surat::count();
        
        $surat = Surat::with(['warga', 'jenisSurat'])
            ->latest()
            ->take(10)
            ->get();
            
        $counts = [
            'menunggu' => Surat::where('status', 'menunggu')->count(),
            'diproses' => Surat::where('status', 'diproses')->count(),
            'selesai' => Surat::where('status', 'selesai')->count(),
            'ditolak' => Surat::where('status', 'ditolak')->count(),
        ];

        return view('admin.dashboard', compact('totalWarga', 'totalSurat', 'surat', 'counts'));
    }
}