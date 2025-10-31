<?php

namespace App\Models;

use App\Observers\VariantSizeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(VariantSizeObserver::class)]
class VariantSize extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'product_variant_id',
        'size_id',
        'production_cost',
        'selling_price',
        'minimum_stock',
        'sku',
        'barcode',
        'current_stock',
    ];
    // Melakukan casting price dari bawaan desimal ke integer untuk menghindari kesalahan input harga (Human Error)
    protected $casts = [
        'production_cost' => 'integer',
        'selling_price' => 'integer',
    ];

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
    public function variant()
    {
        return $this->productVariant->variant ?? null;
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }
    public function getVariantNameAttribute()
    {
        return $this->productVariant->variant->name ?? '-';
    }

    public function getProductNameAttribute()
    {
        return $this->productVariant->product->name ?? '-';
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function currentStockDetail()
    {
        return $this->hasOne(CurrentStockDetail::class, 'variant_size_id');
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    public function stockOpname()
    {
        return $this->hasOne(StockOpnameDetail::class);
    }
}
