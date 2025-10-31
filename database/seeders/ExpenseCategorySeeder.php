<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Operasional',
            'Gaji',
            'Produksi',
            'Marketing',
            'Logistik',
            'Utilitas',
            'Inventaris',
            'Pajak',
            'Lain-lain',
        ];

        foreach ($categories as $name) {
            ExpenseCategory::create(['name' => $name]);
        }
    }
}
