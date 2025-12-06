<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateNikSeeder extends Seeder
{
    public function run(): void
    {
        // Update admin
        $admin = User::where('email', 'admin@mail.com')->first();
        if ($admin) {
            $admin->update([
                'nik' => '3273010101010001',
                'alamat' => 'Kantor Desa Batukarut, Jl. Raya Batukarut No. 123',
                'no_telepon' => '081234567890'
            ]);
        }

        // Update warga
        $warga = User::where('email', 'warga@mail.com')->first();
        if ($warga) {
            $warga->update([
                'nik' => '3273011508850002',
                'alamat' => 'Jl. Mekar Sari No. 45, RT 01/RW 03, Desa Batukarut',
                'no_telepon' => '081298765432'
            ]);
        }

        // Tambahkan NIK untuk user lain yang kosong
        $usersWithoutNik = User::whereNull('nik')->get();
        foreach ($usersWithoutNik as $index => $user) {
            $user->update([
                'nik' => '3273010101' . str_pad($index + 1000, 4, '0', STR_PAD_LEFT),
                'alamat' => $user->alamat ?? 'Jl. Desa Batukarut No. ' . ($index + 1),
                'no_telepon' => $user->no_telepon ?? '0812' . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT)
            ]);
        }

        $this->command->info('NIK berhasil diupdate!');
    }
}