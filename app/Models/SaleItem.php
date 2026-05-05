<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = ['sale_id', 'item_id', 'quantity', 'price', 'subtotal'];

    /**
     * Get the sale that owns the item.
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the item associated with the sale item.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
