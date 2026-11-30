<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseSeeder extends Seeder
{
    private const TITLES = [
        'Bahan Baku' => 'Pembelian matcha & susu',
        'Kemasan' => 'Cup, sedotan, dan stiker',
        'Gaji' => 'Gaji karyawan gerai',
        'Listrik & Air' => 'Tagihan listrik dan air',
        'Sewa' => 'Sewa kios Telang',
        'Peralatan' => 'Peralatan dapur',
        'Transportasi' => 'Bensin pengantaran',
        'Pemasaran' => 'Iklan media sosial',
        'Lainnya' => 'Biaya umum gerai',
    ];

    /** 60 catatan pengeluaran pada 90 hari terakhir. */
    public function run(): void
    {
        $adminId = User::query()->where('role', 'ADMIN')->value('id');
        $categories = Expense::CATEGORIES;
        $categoryCount = count($categories);
        $now = now();
        $rows = [];

        for ($i = 1; $i <= 60; $i++) {
            $category = $categories[($i - 1) % $categoryCount];
            $expenseDate = $now->copy()->subDays(($i * 3) % 90)->toDateString();
            $amount = 25000 + (($i * 137) % 40) * 5000;

            $rows[] = [
                'title' => self::TITLES[$category].' #'.$i,
                'category' => $category,
                'amount' => $amount,
                'expense_date' => $expenseDate,
                'notes' => $i % 5 === 0 ? 'Catatan demo pengeluaran ke-'.$i : null,
                'user_id' => $adminId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 25) as $chunk) {
            DB::table('expenses')->insert($chunk);
        }
    }
}
