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
        DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->update(['order_items.cost_price' => DB::raw('products.cost_price')]);
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
};
