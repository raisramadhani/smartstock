<?php

namespace App\Observers;

use App\Models\StockOpname;
use App\Models\StockOpnameDetail;

class StockOpnameDetailObserver
{
    /**
     * Handle the StockOpnameDetail "created" event.
     */
    public function created(StockOpnameDetail $stockOpnameDetail): void
    {
        StockOpname::query()
            ->where('id', $stockOpnameDetail->stock_opname_id)
            ->increment('total_deviation', $stockOpnameDetail->stock_difference);
    }

    /**
     * Handle the StockOpnameDetail "updated" event.
     */
    public function updated(StockOpnameDetail $stockOpnameDetail): void
    {
        StockOpname::query()
            ->where('id', $stockOpnameDetail->stock_opname_id)
            ->increment('total_deviation', $stockOpnameDetail->stock_difference);
    }

    /**
     * Handle the StockOpnameDetail "deleted" event.
     */
    public function deleted(StockOpnameDetail $stockOpnameDetail): void
    {
        //
    }

    /**
     * Handle the StockOpnameDetail "restored" event.
     */
    public function restored(StockOpnameDetail $stockOpnameDetail): void
    {
        //
    }

    /**
     * Handle the StockOpnameDetail "force deleted" event.
     */
    public function forceDeleted(StockOpnameDetail $stockOpnameDetail): void
    {
        //
    }
}
