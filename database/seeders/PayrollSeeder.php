<?php

namespace Database\Seeders;

use App\Models\Payroll;
use App\Models\User;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $anggota = User::where('role', 'anggota')->get();

        $salaryData = [
            ['gaji_pokok' => 4500000, 'tunjangan_makan' => 500000, 'tunjangan_transport' => 300000, 'tunjangan_kesehatan' => 200000, 'lembur' => 150000, 'lembur_jam' => 6, 'bonus' => 0, 'potongan_bpjs' => 225000, 'potongan_pph' => 112500, 'potongan_lain' => 0],
            ['gaji_pokok' => 4200000, 'tunjangan_makan' => 500000, 'tunjangan_transport' => 300000, 'tunjangan_kesehatan' => 200000, 'lembur' => 250000, 'lembur_jam' => 10, 'bonus' => 500000, 'potongan_bpjs' => 210000, 'potongan_pph' => 105000, 'potongan_lain' => 50000],
            ['gaji_pokok' => 4000000, 'tunjangan_makan' => 500000, 'tunjangan_transport' => 300000, 'tunjangan_kesehatan' => 200000, 'lembur' => 0, 'lembur_jam' => 0, 'bonus' => 0, 'potongan_bpjs' => 200000, 'potongan_pph' => 100000, 'potongan_lain' => 0],
            ['gaji_pokok' => 4300000, 'tunjangan_makan' => 500000, 'tunjangan_transport' => 300000, 'tunjangan_kesehatan' => 200000, 'lembur' => 100000, 'lembur_jam' => 4, 'bonus' => 300000, 'potongan_bpjs' => 215000, 'potongan_pph' => 107500, 'potongan_lain' => 0],
            ['gaji_pokok' => 3800000, 'tunjangan_makan' => 500000, 'tunjangan_transport' => 300000, 'tunjangan_kesehatan' => 200000, 'lembur' => 375000, 'lembur_jam' => 15, 'bonus' => 0, 'potongan_bpjs' => 190000, 'potongan_pph' => 95000, 'potongan_lain' => 100000],
        ];

        foreach ($anggota as $i => $member) {
            $data = $salaryData[$i];

            $payroll = new Payroll(array_merge($data, [
                'user_id' => $member->id,
                'periode' => '2024-03',
                'generated_by' => $admin->id,
            ]));

            $payroll->calculateTotals();
            $payroll->status = 'published';
            $payroll->save();
        }
    }
}
