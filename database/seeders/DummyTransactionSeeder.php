<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\VariantSize;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Membuat data dummy transaksi untuk dashboard demo
     * Target: Omzet sekitar 200 juta dalam 2 bulan terakhir (bulan ini + bulan lalu)
     */
    public function run(): void
    {
        // Ambil semua variant sizes yang ada
        $variantSizes = VariantSize::with('productVariant')->get();

        if ($variantSizes->isEmpty()) {
            $this->command->warn('Tidak ada variant sizes. Jalankan DemoProductSeeder terlebih dahulu.');
            return;
        }

        $this->command->info('Membuat data dummy transaksi...');

        // Target omzet: 200 juta dalam 2 bulan (bulan ini + bulan lalu)
        // Rata-rata per hari: 6.67 juta
        // Asumsi harga rata-rata: 300k per item
        // Maka butuh sekitar 22-25 transaksi per hari

        // September 1-30 dan Oktober 1-31 (2 bulan penuh)
        $startDate = Carbon::create(2025, 9, 1)->startOfDay();
        $endDate = Carbon::create(2025, 10, 31)->endOfDay();
        $totalOmzet = 0;
        $totalTransactions = 0;

        // Tipe penjualan yang valid dari StockMovementHelper
        $soldTypes = ['sold', 'sold_by_discount', 'sold_by_package_deal', 'sold_by_pre_order', 'sold_by_package_business'];

        // Generate transaksi untuk September dan Oktober lengkap (61 hari)
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            // Variasi jumlah transaksi per hari (15-30 transaksi)
            $transactionsPerDay = rand(15, 30);

            for ($i = 0; $i < $transactionsPerDay; $i++) {
                // Pilih random variant size
                $variantSize = $variantSizes->random();

                // Hitung harga
                $sellingPrice = $variantSize->selling_price ?? rand(150000, 500000);
                $productionCost = $variantSize->production_cost ?? (int)($sellingPrice * 0.6);

                // Random quantity (1-5 item per transaksi)
                $quantity = rand(1, 5);

                // Pilih tipe penjualan random
                $saleType = $soldTypes[array_rand($soldTypes)];

                // Tentukan harga final berdasarkan tipe
                $finalPrice = $sellingPrice;
                if ($saleType === 'sold_by_discount') {
                    // Diskon 20%
                    $finalPrice = (int)($sellingPrice * 0.8);
                } elseif ($saleType === 'sold_by_package_deal') {
                    // Paket hemat diskon 15%
                    $finalPrice = (int)($sellingPrice * 0.85);
                } elseif ($saleType === 'sold_by_package_business') {
                    // Paket usaha diskon 25%
                    $finalPrice = (int)($sellingPrice * 0.75);
                }

                // Random jam transaksi
                $transactionTime = $date->copy()
                    ->setHour(rand(8, 20))
                    ->setMinute(rand(0, 59))
                    ->setSecond(rand(0, 59));

                // Buat transaksi penjualan
                StockMovement::create([
                    'variant_size_id' => $variantSize->id,
                    'type' => $saleType,
                    'quantity' => -$quantity, // Negatif karena keluar
                    'original_price' => $sellingPrice,
                    'final_price' => $finalPrice,
                    'production_cost' => $productionCost,
                    'movement_at' => $transactionTime,
                    'created_at' => $transactionTime,
                    'updated_at' => $transactionTime,
                    'note' => 'Transaksi demo - ' . \App\Helpers\StockMovementHelper::getLabel($saleType),
                    'sold_to' => 'Customer ' . rand(1, 100),
                ]);

                $totalOmzet += ($finalPrice * $quantity);
                $totalTransactions++;
            }

            // Beberapa hari ada retur (10% chance per hari)
            if (rand(1, 100) <= 10) {
                $variantSize = $variantSizes->random();
                $returTime = $date->copy()
                    ->setHour(rand(10, 18))
                    ->setMinute(rand(0, 59));

                StockMovement::create([
                    'variant_size_id' => $variantSize->id,
                    'type' => 'return_in',
                    'quantity' => rand(1, 3),
                    'original_price' => $variantSize->selling_price ?? rand(150000, 500000),
                    'movement_at' => $returTime,
                    'created_at' => $returTime,
                    'updated_at' => $returTime,
                    'note' => 'Retur produk - demo',
                ]);
            }
        }

        $this->command->info("✓ Berhasil membuat {$totalTransactions} transaksi");
        $this->command->info("✓ Total omzet: Rp " . number_format($totalOmzet, 0, ',', '.'));

        // Buat data expense dummy
        $this->createDummyExpenses($startDate, $endDate);
    }

    private function createDummyExpenses($startDate, $endDate)
    {
        $this->command->info('Membuat data dummy pengeluaran...');

        // Ambil kategori expense
        $produksiCategory = ExpenseCategory::where('name', 'Produksi')->first();
        $operasionalCategory = ExpenseCategory::where('name', 'Operasional')->first();
        $gajiCategory = ExpenseCategory::where('name', 'Gaji')->first();

        if (!$produksiCategory || !$operasionalCategory) {
            $this->command->warn('Kategori expense tidak lengkap.');
            return;
        }

        $totalExpenses = 0;
        $daysInRange = $startDate->diffInDays($endDate);

        // Expense Produksi (beberapa kali dalam 2 bulan)
        for ($i = 0; $i < 15; $i++) {
            $expenseDate = Carbon::parse($startDate)->addDays(rand(0, $daysInRange));
            $amount = rand(3000000, 8000000); // 3-8 juta

            Expense::create([
                'category_id' => $produksiCategory->id,
                'description' => 'Biaya bahan baku produksi batch ' . ($i + 1),
                'amount' => $amount,
                'expense_date' => $expenseDate,
                'status' => 'lunas',
                'created_at' => $expenseDate,
                'updated_at' => $expenseDate,
            ]);

            $totalExpenses += $amount;
        }

        // Expense Operasional (lebih sering, untuk 2 bulan)
        for ($i = 0; $i < 30; $i++) {
            $expenseDate = Carbon::parse($startDate)->addDays(rand(0, $daysInRange));
            $amount = rand(500000, 2000000); // 500k - 2jt

            Expense::create([
                'category_id' => $operasionalCategory->id,
                'description' => 'Biaya operasional: ' . ['Listrik', 'Air', 'Internet', 'Transportasi', 'ATK'][rand(0, 4)],
                'amount' => $amount,
                'expense_date' => $expenseDate,
                'status' => rand(1, 10) > 2 ? 'lunas' : 'pending', // 80% lunas
                'created_at' => $expenseDate,
                'updated_at' => $expenseDate,
            ]);

            if (rand(1, 10) > 2) {
                $totalExpenses += $amount;
            }
        }

        // Gaji karyawan (2x untuk 2 bulan: September dan Oktober)
        if ($gajiCategory) {
            // Gaji September
            $gajiSeptemberDate = Carbon::create(2025, 9, 25);
            $gajiAmountSept = rand(15000000, 25000000);

            Expense::create([
                'category_id' => $gajiCategory->id,
                'description' => 'Gaji karyawan bulan September 2025',
                'amount' => $gajiAmountSept,
                'expense_date' => $gajiSeptemberDate,
                'status' => 'lunas',
                'created_at' => $gajiSeptemberDate,
                'updated_at' => $gajiSeptemberDate,
            ]);

            $totalExpenses += $gajiAmountSept;

            // Gaji Oktober
            $gajiOktoberDate = Carbon::create(2025, 10, 25);
            $gajiAmountOkt = rand(15000000, 25000000);

            Expense::create([
                'category_id' => $gajiCategory->id,
                'description' => 'Gaji karyawan bulan Oktober 2025',
                'amount' => $gajiAmountOkt,
                'expense_date' => $gajiOktoberDate,
                'status' => 'lunas',
                'created_at' => $gajiOktoberDate,
                'updated_at' => $gajiOktoberDate,
            ]);

            $totalExpenses += $gajiAmountOkt;
        }

        $this->command->info("✓ Berhasil membuat data expense");
        $this->command->info("✓ Total pengeluaran: Rp " . number_format($totalExpenses, 0, ',', '.'));
    }
}
