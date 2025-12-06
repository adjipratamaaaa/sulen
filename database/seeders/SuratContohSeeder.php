<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Surat;
use App\Models\User;
use App\Models\JenisSurat;

class SuratContohSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil warga contoh
        $warga = User::where('email', 'warga@mail.com')->first();
        $admin = User::where('email', 'admin@mail.com')->first();
        
        if (!$warga || !$admin) {
            $this->command->error('User warga atau admin tidak ditemukan!');
            return;
        }

        // Ambil jenis surat
        $jenisSurat = JenisSurat::all();

        // Buat surat contoh untuk setiap jenis
        foreach ($jenisSurat as $jenis) {
            $dataForm = [];
            
            switch ($jenis->nama) {
                case 'Surat Keterangan Tidak Mampu':
                    $dataForm = [
                        'keperluan' => 'Pengajuan Bantuan Sosial',
                        'penghasilan' => 1500000,
                        'jumlah_tanggungan' => 4
                    ];
                    break;
                    
                case 'Surat Keterangan Domisili':
                    $dataForm = [
                        'alamat_domisili' => 'Jl. Mekar Sari No. 45, RT 01/RW 03, Desa Batukarut, Kec. Cililin',
                        'sejak_tahun' => 2015,
                        'bukti_tinggal' => 'Sertifikat Hak Milik'
                    ];
                    break;
                    
                case 'Surat Pengantar Nikah':
                    $dataForm = [
                        'nama_pasangan' => 'Siti Nurhaliza',
                        'tanggal_nikah' => '2024-06-15',
                        'tempat_nikah' => 'Masjid Al-Hikmah Desa Batukarut',
                        'nama_wali' => 'Ahmad Sudirman'
                    ];
                    break;
            }

            Surat::create([
                'warga_id' => $warga->id,
                'jenis_surat_id' => $jenis->id,
                'data_form' => $dataForm,
                'status' => 'selesai',
                'catatan_admin' => 'Surat sudah diverifikasi dan sesuai dengan dokumen yang diberikan.',
                'nomor_surat' => 'SUR/' . str_pad($jenis->id, 3, '0', STR_PAD_LEFT) . '/01/2024',
                'tanggal_surat' => now()->subDays(rand(1, 30)),
                'file_path' => 'pdf/surat_contoh_' . $jenis->id . '.pdf'
            ]);
        }

        $this->command->info('Surat contoh berhasil dibuat!');
    }
}