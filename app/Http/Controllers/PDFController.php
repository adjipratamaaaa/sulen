<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PDFController extends Controller
{
    public function generateSurat($id)
    {
        // Cek apakah user berhak akses surat ini
        $surat = Surat::with(['warga', 'jenisSurat'])->findOrFail($id);
        
        // Cek authorization
        if (Auth::check()) {
            // Jika login, cek apakah user adalah pemilik atau admin
            $user = Auth::user();
            if ($user->role === 'admin' || $user->id === $surat->warga_id) {
                // User berhak akses
            } else {
                abort(403, 'Anda tidak memiliki akses ke surat ini.');
            }
        } else {
            // Jika belum login, redirect ke login
            return redirect()->route('login');
        }
        
        // Pastikan data_form adalah array
        if (is_string($surat->data_form)) {
            $surat->data_form = json_decode($surat->data_form, true);
        }
        
        $pdf = Pdf::loadView('pdf.surat', compact('surat'))
            ->setPaper('A4', 'portrait')
            ->setOption('defaultFont', 'Helvetica');
            
        return $pdf->stream('surat_' . $surat->id . '.pdf');
    }
}