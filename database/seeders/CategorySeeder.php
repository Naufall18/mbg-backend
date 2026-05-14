<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Dana MBG',
                'type' => 'pemasukan',
                'icon' => '💰',
                'color' => '#10b981',
            ],
            [
                'name' => 'Bonus',
                'type' => 'pemasukan',
                'icon' => '🎁',
                'color' => '#f59e0b',
            ],
            [
                'name' => 'Gaji Karyawan',
                'type' => 'pengeluaran',
                'icon' => '👤',
                'color' => '#3b82f6',
            ],
            [
                'name' => 'Bahan Baku',
                'type' => 'pengeluaran',
                'icon' => '🥬',
                'color' => '#ef4444',
            ],
            [
                'name' => 'Operasional',
                'type' => 'pengeluaran',
                'icon' => '⚙️',
                'color' => '#8b5cf6',
            ],
            [
                'name' => 'Distribusi',
                'type' => 'pengeluaran',
                'icon' => '🚚',
                'color' => '#ec4899',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
