<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed demo lengkap dan destruktif: data lama dihapus lebih dulu.
     *
     * Jalankan dengan: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // Urutan dari child ke parent agar aman di SQLite maupun MySQL.
        foreach ([
            'payments',
            'order_items',
            'orders',
            'low_stock_alerts',
            'product_variants',
            'products',
            'expenses',
            'users',
        ] as $table) {
            $this->truncate($table);
        }

        Schema::enableForeignKeyConstraints();

        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            ExpenseSeeder::class,
        ]);
    }

    private function truncate(string $table): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        // TRUNCATE tidak tersedia untuk SQLite; DELETE + reset sequence setara.
        if ($driver === 'sqlite') {
            $connection->table($table)->delete();

            if (Schema::hasTable('sqlite_sequence')) {
                $connection->table('sqlite_sequence')->where('name', $table)->delete();
            }

            return;
        }

        $connection->table($table)->truncate();
    }
}
