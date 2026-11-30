<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PRK-128: HPP per satuan disimpan (snapshot) saat pesanan dibuat,
        // sehingga perubahan harga modal produk di kemudian hari tidak mengubah laporan lama.
        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('cost_price')->default(0)->after('unit_price');
        });

        // Pesanan lama belum punya snapshot: isi dengan HPP produk saat ini (perkiraan terbaik).
        // Subquery correlated lebih portabel daripada JOIN UPDATE (SQLite tidak mendukungnya).
        DB::table('order_items')->update([
            'cost_price' => DB::raw(
                '(SELECT products.cost_price FROM products WHERE products.id = order_items.product_id)'
            ),
        ]);
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
};
