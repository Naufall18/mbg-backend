<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $users = User::where('role', 'anggota')->get();
        $categories = Category::all();

        $pemasukanCategories = $categories->where('type', 'pemasukan');
        $pengeluaranCategories = $categories->where('type', 'pengeluaran');

        $transactions = [
            // Pemasukan
            [
                'type' => 'pemasukan',
                'category_id' => $pemasukanCategories->where('name', 'Dana MBG')->first()->id,
                'amount' => 50000000,
                'description' => 'Dana MBG bulan Maret 2024 dari Kemensos',
                'status' => 'approved',
                'transaction_date' => '2024-03-01',
            ],
            [
                'type' => 'pemasukan',
                'category_id' => $pemasukanCategories->where('name', 'Dana MBG')->first()->id,
                'amount' => 75000000,
                'description' => 'Dana MBG tambahan untuk program percepatan',
                'status' => 'approved',
                'transaction_date' => '2024-03-05',
            ],
            [
                'type' => 'pemasukan',
                'category_id' => $pemasukanCategories->where('name', 'Bonus')->first()->id,
                'amount' => 5000000,
                'description' => 'Bonus target distribusi tercapai',
                'status' => 'approved',
                'transaction_date' => '2024-03-15',
            ],
            [
                'type' => 'pemasukan',
                'category_id' => $pemasukanCategories->where('name', 'Dana MBG')->first()->id,
                'amount' => 30000000,
                'description' => 'Dana MBG dari Pemda setempat',
                'status' => 'pending',
                'transaction_date' => '2024-03-20',
            ],

            // Pengeluaran
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 15000000,
                'description' => 'Pembelian beras 500kg',
                'status' => 'approved',
                'transaction_date' => '2024-03-02',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 8500000,
                'description' => 'Pembelian sayuran dan lauk pauk mingguan',
                'status' => 'approved',
                'transaction_date' => '2024-03-04',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 12000000,
                'description' => 'Pembelian daging ayam dan telur bulk',
                'status' => 'approved',
                'transaction_date' => '2024-03-07',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Operasional')->first()->id,
                'amount' => 3500000,
                'description' => 'Biaya listrik dan air bulan Maret',
                'status' => 'approved',
                'transaction_date' => '2024-03-05',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Operasional')->first()->id,
                'amount' => 2000000,
                'description' => 'Pembelian perlengkapan dapur',
                'status' => 'approved',
                'transaction_date' => '2024-03-08',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Distribusi')->first()->id,
                'amount' => 5000000,
                'description' => 'Biaya transportasi distribusi makanan ke 10 sekolah',
                'status' => 'approved',
                'transaction_date' => '2024-03-10',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Distribusi')->first()->id,
                'amount' => 3000000,
                'description' => 'Biaya bensin dan tol armada distribusi',
                'status' => 'approved',
                'transaction_date' => '2024-03-12',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Gaji Karyawan')->first()->id,
                'amount' => 25000000,
                'description' => 'Pembayaran gaji karyawan bulan Maret (parsial)',
                'status' => 'approved',
                'transaction_date' => '2024-03-25',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 7500000,
                'description' => 'Pembelian bumbu dan minyak goreng',
                'status' => 'pending',
                'transaction_date' => '2024-03-18',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Operasional')->first()->id,
                'amount' => 1500000,
                'description' => 'Biaya maintenance peralatan masak',
                'status' => 'pending',
                'transaction_date' => '2024-03-19',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Distribusi')->first()->id,
                'amount' => 4000000,
                'description' => 'Sewa kendaraan tambahan distribusi',
                'status' => 'rejected',
                'transaction_date' => '2024-03-14',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 20000000,
                'description' => 'Pembelian bahan makanan premium (ditolak - over budget)',
                'status' => 'rejected',
                'transaction_date' => '2024-03-16',
            ],
            // More mixed
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Operasional')->first()->id,
                'amount' => 800000,
                'description' => 'Pembelian masker dan sarung tangan dapur',
                'status' => 'approved',
                'transaction_date' => '2024-03-09',
            ],
            [
                'type' => 'pemasukan',
                'category_id' => $pemasukanCategories->where('name', 'Dana MBG')->first()->id,
                'amount' => 10000000,
                'description' => 'Donasi dari CSR perusahaan lokal',
                'status' => 'approved',
                'transaction_date' => '2024-03-22',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Bahan Baku')->first()->id,
                'amount' => 6000000,
                'description' => 'Pembelian buah-buahan segar',
                'status' => 'pending',
                'transaction_date' => '2024-03-23',
            ],
            [
                'type' => 'pengeluaran',
                'category_id' => $pengeluaranCategories->where('name', 'Distribusi')->first()->id,
                'amount' => 2500000,
                'description' => 'Biaya packaging makanan',
                'status' => 'approved',
                'transaction_date' => '2024-03-11',
            ],
        ];

        foreach ($transactions as $i => $data) {
            $user = $users[$i % $users->count()];

            $trxData = array_merge($data, [
                'user_id' => $user->id,
            ]);

            if ($data['status'] === 'approved') {
                $trxData['approved_by'] = $admin->id;
                $trxData['approved_at'] = Carbon::parse($data['transaction_date'])->addDay();
            }

            if ($data['status'] === 'rejected') {
                $trxData['approved_by'] = $admin->id;
                $trxData['approved_at'] = Carbon::parse($data['transaction_date'])->addDay();
                $trxData['rejection_reason'] = 'Melebihi anggaran yang telah ditetapkan.';
            }

            Transaction::create($trxData);
        }
    }
}
