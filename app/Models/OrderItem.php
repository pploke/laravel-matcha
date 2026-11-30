<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'sweetness',
        'note',
        'unit_price',
        'cost_price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'cost_price' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /** Total HPP baris ini (snapshot HPP x jumlah). */
    public function getTotalCostAttribute(): int
    {
        return (int) $this->cost_price * (int) $this->quantity;
    }

    public function getSubtotalAttribute(): int
    {
        return (int) $this->unit_price * (int) $this->quantity;
    }
}
