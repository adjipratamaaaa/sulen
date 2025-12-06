<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AjuanSuratController extends Controller
{
    /**
     * Menampilkan halaman pilihan jenis surat
     */
    public function pilihJenisSurat()
    {
        $jenisSurat = JenisSurat::aktif()->get();
        return view('warga.pilih-jenis', compact('jenisSurat'));
    }

    /**
     * Menampilkan form pengajuan surat berdasarkan jenis
     */
    public function formAjuan($id)
    {
        $jenisSurat = JenisSurat::aktif()->findOrFail($id);
        
        // Decode JSON form_fields ke array
        $formFields = is_string($jenisSurat->form_fields) 
            ? json_decode($jenisSurat->form_fields, true)
            : $jenisSurat->form_fields;
        
        return view('warga.form-ajuan', compact('jenisSurat', 'formFields'));
    }

    /**
     * Menyimpan pengajuan surat baru
     */
    public function storeAjuan(Request $request, $id)
    {
        $jenisSurat = JenisSurat::aktif()->findOrFail($id);
        
        // Decode form_fields untuk validasi
        $formFields = is_string($jenisSurat->form_fields) 
            ? json_decode($jenisSurat->form_fields, true)
            : $jenisSurat->form_fields;
            
        $request->validate($this->generateValidationRules($formFields));

        $surat = Surat::create([
            'warga_id' => Auth::id(),
            'jenis_surat_id' => $id,
            'data_form' => $request->except(['_token']),
            'status' => 'menunggu',
        ]);

        return redirect()->route('warga.dashboard')
            ->with('success', 'Pengajuan surat berhasil dikirim. Menunggu verifikasi admin.');
    }

    /**
     * Menampilkan detail pengajuan surat
     */
    public function detailAjuan($id)
    {
        $surat = Surat::where('warga_id', Auth::id())
            ->with(['jenisSurat', 'warga'])
            ->findOrFail($id);
            
        return view('warga.detail-ajuan', compact('surat'));
    }

    /**
     * Download PDF untuk warga
     */
    public function downloadPDF($id)
    {
        // Hanya boleh akses surat milik sendiri
        $surat = Surat::where('warga_id', Auth::id())
            ->with(['jenisSurat', 'warga'])
            ->findOrFail($id);
        
        // Pastikan surat sudah selesai
        if ($surat->status !== 'selesai') {
            return redirect()->back()->with('error', 'Surat belum selesai diproses.');
        }
        
        // Jika file sudah ada, tampilkan
        if ($surat->file_path && file_exists(storage_path('app/public/' . $surat->file_path))) {
            return response()->file(storage_path('app/public/' . $surat->file_path));
        }
        
        // Jika file belum ada, generate baru
        try {
            // Pastikan data_form adalah array
            if (is_string($surat->data_form)) {
                $surat->data_form = json_decode($surat->data_form, true);
            }
            
            $pdf = Pdf::loadView('pdf.surat', compact('surat'))
                ->setPaper('A4', 'portrait')
                ->setOption('defaultFont', 'Helvetica');
            
            // Simpan file PDF
            $filename = 'surat_' . $surat->id . '_' . time() . '.pdf';
            $path = 'pdf/' . $filename;
            
            // Buat folder jika belum ada
            $pdfDir = storage_path('app/public/pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            $pdf->save(storage_path('app/public/' . $path));
            
            // Update path file di database
            $surat->update(['file_path' => $path]);
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Generate validation rules dari form_fields
     */
    private function generateValidationRules($formFields)
    {
        $rules = [];
        if (is_array($formFields)) {
            foreach ($formFields as $field) {
                $rule = [];
                if ($field['required'] ?? false) {
                    $rule[] = 'required';
                }
                if ($field['type'] == 'email') {
                    $rule[] = 'email';
                }
                if ($field['type'] == 'number') {
                    $rule[] = 'numeric';
                }
                $rules[$field['name']] = implode('|', $rule);
            }
        }
        return $rules;
    }
}