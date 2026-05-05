<?php

namespace App\Observers;

use App\Models\Stock;

class StockObserver
{
    /**
     * Handle the Stock "created" event.
     */
    public function created(Stock $stock): void
    {
        // Pastikan relasi load jika belum
        $item = $stock->item;
        
        if ($item) {
            if ($stock->type === 'in') {
                $item->increment('quantity', $stock->quantity);
            } elseif ($stock->type === 'out') {
                $item->decrement('quantity', $stock->quantity);
            }
        }
    }

    /**
     * Handle the Stock "deleted" event.
     */
    public function deleted(Stock $stock): void
    {
        // Batalkan efek ke tabel `items` jika transaksi stok dihapus
        $item = $stock->item;
        
        if ($item) {
            if ($stock->type === 'in') {
                $item->decrement('quantity', $stock->quantity);
            } elseif ($stock->type === 'out') {
                $item->increment('quantity', $stock->quantity);
            }
        }
    }
}
