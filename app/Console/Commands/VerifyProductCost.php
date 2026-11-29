<?php

namespace App\Console\Commands;

use App\Services\ProfitReportService;
use Illuminate\Console\Command;

class VerifyProductCost extends Command
{
    protected $signature = 'hpp:verify';

    protected $description = 'Verifikasi data HPP (harga modal) produk aktif sebelum menghitung laba';

    public function handle(ProfitReportService $service): int
    {
        $issues = $service->productsWithCostIssues();

        if ($issues->isEmpty()) {
            $this->info('Semua produk aktif memiliki data HPP yang valid.');

            return self::SUCCESS;
        }

        $this->warn($issues->count() . ' produk perlu diperbaiki HPP-nya:');
        $this->table(
            ['ID', 'Produk', 'Harga Jual', 'HPP', 'Masalah'],
            $issues->map(fn ($row) => [
                $row['product']->id,
                $row['product']->name,
                $row['product']->base_price,
                $row['product']->cost_price,
                $row['issue'],
            ])->all()
        );
        $this->line('Perbaiki lewat Admin > Daftar Produk > Edit (kolom "Harga modal").');

        return self::FAILURE;
    }
}
