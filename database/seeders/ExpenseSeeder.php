<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['lunas', 'pending'];
        $categories = ExpenseCategory::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No ExpenseCategory records found. Seed ExpenseCategory first.');
            return;
        }

        // 10 data 'lunas' untuk hari ini
        for ($i = 0; $i < 10; $i++) {
            Expense::create([
                'category_id' => $categories->random()->id,
                'description' => 'Expense (Today) #' . ($i + 1),
                'amount' => rand(50000, 500000),
                'status' => 'lunas',
                'expense_date' => now(),
                'due_date' => null,
                'paid_at' => now(),
            ]);
        }

        // 30 data acak dalam 3 bulan terakhir
        for ($i = 10; $i < 40; $i++) {
            $status = $statuses[array_rand($statuses)];
            $expenseData = [
                'category_id' => $categories->random()->id,
                'description' => 'Expense #' . ($i + 1),
                'amount' => rand(50000, 500000),
                'status' => $status,
            ];

            if ($status === 'lunas') {
                $randomDate = Carbon::now()->subDays(rand(1, 90));
                $expenseData['expense_date'] = $randomDate;
                $expenseData['paid_at'] = $randomDate;
                $expenseData['due_date'] = null;
            } else {
                $dueDate = Carbon::now()->subDays(rand(1, 90))->addDays(rand(1, 30));
                $paidAt = $dueDate->copy()->addDays(rand(1, 10));
                $expenseData['expense_date'] = null;
                $expenseData['due_date'] = $dueDate;
                $expenseData['paid_at'] = $paidAt;
            }

            Expense::create($expenseData);
        }
    }
}
