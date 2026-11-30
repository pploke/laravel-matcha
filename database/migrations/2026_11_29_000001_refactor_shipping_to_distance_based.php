<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ongkir berbasis jarak rute menggantikan ongkir RajaOngkir berbasis berat.
     * tracking_number sengaja dipertahankan (resi dicatat manual oleh gerai).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('customer_lat', 10, 7)->nullable();
            $table->decimal('customer_lng', 10, 7)->nullable();
            $table->text('customer_address_detail')->nullable();
            $table->decimal('distance_km', 6, 2)->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->nullable();
            $table->string('delivery_status', 30)->nullable();
            $table->timestamp('delivery_status_updated_at')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_courier',
                'shipping_service',
                'shipping_etd',
                'shipping_destination_id',
                'shipping_destination_label',
                'shipping_weight_grams',
                'shipping_postal_code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_lat',
                'customer_lng',
                'customer_address_detail',
                'distance_km',
                'estimated_minutes',
                'delivery_status',
                'delivery_status_updated_at',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_courier')->nullable();
            $table->string('shipping_service')->nullable();
            $table->string('shipping_etd')->nullable();
            $table->string('shipping_destination_id')->nullable();
            $table->string('shipping_destination_label')->nullable();
            $table->integer('shipping_weight_grams')->default(0);
            $table->string('shipping_postal_code')->nullable();
        });
    }
};
