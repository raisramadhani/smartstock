<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentStockDetail extends Model
{
    protected $table = 'current_stock_details';

    public $timestamps = false;

    public function variantSize()
    {
        return $this->belongsTo(VariantSize::class, 'variant_size_id');
    }
}
