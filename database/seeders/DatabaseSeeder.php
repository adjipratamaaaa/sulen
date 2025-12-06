<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JenisSurat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin dengan NIK lengkap
        User::create([
            'name' => 'Admin Surat',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nik' => '3273010101010001', // 16 digit NIK
            'alamat' => 'Kantor Desa Batukarut, Jl. Raya Batukarut No. 123',
            'no_telepon' => '081234567890',
        ]);

        // Buat warga contoh dengan NIK lengkap
        User::create([
            'name' => 'Warga Contoh',
            'email' => 'warga@mail.com',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'nik' => '3273011508850002', // Format: 327301[TTTTBBHH]0002
            'alamat' => 'Jl. Mekar Sari No. 45, RT 01/RW 03, Desa Batukarut',
            'no_telepon' => '081298765432',
        ]);

        // Buat beberapa warga contoh lainnya
        $wargaContoh = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@mail.com',
                'password' => Hash::make('password123'),
                'role' => 'warga',
                'nik' => '3273011201900003',
                'alamat' => 'Jl. Cempaka No. 12, RT 02/RW 01, Desa Batukarut',
                'no_telepon' => '081311223344',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@mail.com',
                'password' => Hash::make('password123'),
                'role' => 'warga',
                'nik' => '3273012503920004',
                'alamat' => 'Jl. Mawar No. 8, RT 03/RW 02, Desa Batukarut',
                'no_telepon' => '081322334455',
            ],
            [
                'name' => 'Ahmad Yani',
                'email' => 'ahmad@mail.com',
                'password' => Hash::make('password123'),
                'role' => 'warga',
                'nik' => '3273010406770005',
                'alamat' => 'Jl. Melati No. 21, RT 01/RW 04, Desa Batukarut',
                'no_telepon' => '081333445566',
            ]
        ];

        foreach ($wargaContoh as $warga) {
            User::create($warga);
        }

        // Buat jenis surat (sama seperti sebelumnya)
        $jenisSurat = [
            [
                'nama' => 'Surat Keterangan Tidak Mampu',
                'template' => 'template_sktm',
                'form_fields' => json_encode([
                    [
                        'name' => 'keperluan',
                        'label' => 'Keperluan',
                        'type' => 'text',
                        'required' => true
                    ],
                    [
                        'name' => 'penghasilan',
                        'label' => 'Penghasilan Per Bulan (Rp)',
                        'type' => 'number',
                        'required' => true
                    ],
                    [
                        'name' => 'jumlah_tanggungan',
                        'label' => 'Jumlah Tanggungan Keluarga',
                        'type' => 'number',
                        'required' => true
                    ]
                ]),
                'aktif' => true
            ],
            [
                'nama' => 'Surat Keterangan Domisili',
                'template' => 'template_domisili',
                'form_fields' => json_encode([
                    [
                        'name' => 'alamat_domisili',
                        'label' => 'Alamat Domisili Lengkap',
                        'type' => 'textarea',
                        'required' => true
                    ],
                    [
                        'name' => 'sejak_tahun',
                        'label' => 'Tinggal Sejak Tahun',
                        'type' => 'number',
                        'required' => true
                    ],
                    [
                        'name' => 'bukti_tinggal',
                        'label' => 'Bukti Tempat Tinggal',
                        'type' => 'text',
                        'required' => true,
                        'placeholder' => 'Contoh: Sertifikat/SHGB/Surat Sewa'
                    ]
                ]),
                'aktif' => true
            ],
            [
                'nama' => 'Surat Pengantar Nikah',
                'template' => 'template_nikah',
                'form_fields' => json_encode([
                    [
                        'name' => 'nama_pasangan',
                        'label' => 'Nama Calon Pasangan',
                        'type' => 'text',
                        'required' => true
                    ],
                    [
                        'name' => 'tanggal_nikah',
                        'label' => 'Tanggal Pernikahan',
                        'type' => 'date',
                        'required' => true
                    ],
                    [
                        'name' => 'tempat_nikah',
                        'label' => 'Tempat Pelaksanaan Nikah',
                        'type' => 'text',
                        'required' => true
                    ],
                    [
                        'name' => 'nama_wali',
                        'label' => 'Nama Wali Nikah',
                        'type' => 'text',
                        'required' => true
                    ]
                ]),
                'aktif' => true
            ]
        ];

        foreach ($jenisSurat as $jenis) {
            JenisSurat::create($jenis);
        }
    }
}