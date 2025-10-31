<?php

namespace App\Observers;

use App\Models\StockMovement;
use App\Models\VariantSize;
use Illuminate\Support\Facades\DB;
use App\Helpers\StockMovementHelper;

class StockMovementObserver
{
    /**
     * Handle the StockMovement "created" event.
     */
    public function created(StockMovement $stockMovement): void
    {
        // PERBAIKAN:
        // Hapus logika abs() dan if. Langsung gunakan nilai quantity dari $stockMovement.
        // Method increment() dapat menangani angka negatif (yang akan berfungsi sebagai decrement).
        // $quantity = abs($stockMovement->quantity);
        // if (StockMovementHelper::isNegative($stockMovement->type)) {
        //     $quantity *= -1;
        // }

        VariantSize::where('id', $stockMovement->variant_size_id)
            ->increment('current_stock', $stockMovement->quantity);
    }

    public function updated(StockMovement $stockMovement): void
    {
        // PERBAIKAN: Konsisten dengan method created()
        // Gunakan nilai quantity langsung untuk semua tipe termasuk 'adjustment'
        // Method increment() dapat menangani angka negatif (yang akan berfungsi sebagai decrement).
        
        $originalQuantity = $stockMovement->getOriginal('quantity');
        $newQuantity = $stockMovement->quantity;
        
        $difference = $newQuantity - $originalQuantity;

        VariantSize::where('id', $stockMovement->variant_size_id)
            ->increment('current_stock', $difference);
    }

    public function deleted(StockMovement $stockMovement): void
    {
        // PERBAIKAN: Konsisten dengan method created()
        // Gunakan nilai quantity langsung untuk semua tipe termasuk 'adjustment'
        // Saat delete, kita perlu membalik efek dari movement tersebut
        
        VariantSize::where('id', $stockMovement->variant_size_id)
            ->increment('current_stock', -$stockMovement->quantity);
    }


    /**
     * Handle the StockMovement "restored" event.
     */
    public function restored(StockMovement $stockMovement): void
    {
        //
    }

    /**
     * Handle the StockMovement "force deleted" event.
     */
    public function forceDeleted(StockMovement $stockMovement): void
    {
        //
    }
}
