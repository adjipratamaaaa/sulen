<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class KelolaSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = Surat::with(['warga', 'jenisSurat'])->latest();
        
        // Filter by status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $surat = $query->paginate(10);
        
        return view('admin.kelola-surat', compact('surat'));
    }

    public function detail($id)
    {
        $surat = Surat::with(['warga', 'jenisSurat'])->findOrFail($id);
        
        // Pastikan data_form adalah array
        if (is_string($surat->data_form)) {
            $surat->data_form = json_decode($surat->data_form, true);
        }
        
        return view('admin.detail-surat', compact('surat'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,ditolak,selesai',
            'catatan_admin' => 'nullable|string'
        ]);

        $surat = Surat::findOrFail($id);
        
        $data = [
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ];

        // Generate nomor surat jika status selesai
        if ($request->status == 'selesai') {
            $data['nomor_surat'] = $this->generateNomorSurat();
            $data['tanggal_surat'] = now();
        }

        $surat->update($data);

        return redirect()->back()->with('success', 'Status surat berhasil diperbarui.');
    }

    public function generatePDF($id)
    {
        try {
            $surat = Surat::with(['warga', 'jenisSurat'])->findOrFail($id);
            
            // Pastikan data_form adalah array
            if (is_string($surat->data_form)) {
                $surat->data_form = json_decode($surat->data_form, true);
            }
            
            // Debug: cek data
            // dd($surat);
            
            $pdf = Pdf::loadView('pdf.surat', compact('surat'))
                ->setPaper('A4', 'portrait')
                ->setOption('defaultFont', 'Helvetica');
            
            // Buat folder jika belum ada
            $pdfDir = storage_path('app/public/pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            // Simpan file PDF
            $filename = 'surat_' . $surat->id . '_' . time() . '.pdf';
            $path = 'pdf/' . $filename;
            
            $pdf->save(storage_path('app/public/' . $path));
            
            // Update path file di database
            $surat->update(['file_path' => $path]);
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            // Log error
            Log::error('PDF Generation Error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Gagal generate PDF. Error: ' . $e->getMessage());
        }
    }

    public function viewPDF($id)
    {
        try {
            $surat = Surat::with(['warga', 'jenisSurat'])->findOrFail($id);
            
            if (!$surat->file_path) {
                return redirect()->back()->with('error', 'File PDF belum digenerate.');
            }
            
            $filePath = storage_path('app/public/' . $surat->file_path);
            
            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'File PDF tidak ditemukan di: ' . $filePath);
            }
            
            return response()->file($filePath);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function generateNomorSurat()
    {
        $year = date('Y');
        $month = date('m');
        $count = Surat::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('status', 'selesai')
            ->count() + 1;
            
        return sprintf('SUR/%03d/%s/%s', $count, $month, $year);
    }
}