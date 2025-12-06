<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $surat = Surat::where('warga_id', $user->id)
            ->with('jenisSurat')
            ->latest()
            ->get();
            
        $counts = [
            'menunggu' => Surat::where('warga_id', $user->id)->where('status', 'menunggu')->count(),
            'diproses' => Surat::where('warga_id', $user->id)->where('status', 'diproses')->count(),
            'selesai' => Surat::where('warga_id', $user->id)->where('status', 'selesai')->count(),
            'ditolak' => Surat::where('warga_id', $user->id)->where('status', 'ditolak')->count(),
        ];

        return view('warga.dashboard', compact('user', 'surat', 'counts'));
    }
}