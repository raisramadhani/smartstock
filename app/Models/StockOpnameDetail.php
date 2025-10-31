<?php

namespace App\Models;

use App\Observers\StockOpnameDetailObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(StockOpnameDetailObserver::class)]
class StockOpnameDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'stock_opname_id',
        'variant_size_id',
        'system_stock',
        'physical_stock',
        'stock_difference',
        'stock_movement_id',
    ];

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function variantSize()
    {
        return $this->belongsTo(VariantSize::class);
    }
}
