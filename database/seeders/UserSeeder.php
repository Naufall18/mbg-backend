<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@mbg.test',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'jabatan' => 'Administrator',
            'status' => 'aktif',
        ]);

        // Kasir
        User::create([
            'name' => 'Kasir MBG',
            'email' => 'kasir@mbg.test',
            'phone' => '081234567891',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'jabatan' => 'Kasir',
            'status' => 'aktif',
        ]);

        // 5 Anggota
        $anggotaData = [
            ['name' => 'Ahmad Fauzi', 'jabatan' => 'Staff Distribusi', 'bank_name' => 'BCA', 'no_rekening' => '1234567890'],
            ['name' => 'Siti Nurhaliza', 'jabatan' => 'Staff Operasional', 'bank_name' => 'BNI', 'no_rekening' => '2345678901'],
            ['name' => 'Budi Santoso', 'jabatan' => 'Staff Bahan Baku', 'bank_name' => 'Mandiri', 'no_rekening' => '3456789012'],
            ['name' => 'Dewi Lestari', 'jabatan' => 'Staff Administrasi', 'bank_name' => 'BRI', 'no_rekening' => '4567890123'],
            ['name' => 'Rizky Pratama', 'jabatan' => 'Staff Lapangan', 'bank_name' => 'BSI', 'no_rekening' => '5678901234'],
        ];

        foreach ($anggotaData as $i => $data) {
            User::create([
                'name' => $data['name'],
                'email' => 'anggota' . ($i + 1) . '@mbg.test',
                'phone' => '08123456789' . ($i + 2),
                'password' => Hash::make('password123'),
                'role' => 'anggota',
                'jabatan' => $data['jabatan'],
                'bank_name' => $data['bank_name'],
                'no_rekening' => $data['no_rekening'],
                'status' => 'aktif',
            ]);
        }
    }
}
