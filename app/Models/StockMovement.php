<?php

namespace App\Models;

use App\Observers\StockMovementObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(StockMovementObserver::class)]
class StockMovement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'variant_size_id',
        'type',
        'quantity',
        'note',
        'original_price',
        'final_price',
        'movement_at',
        'production_cost',
        'sold_to',

    ];
    // Melakukan casting price dari bawaan desimal ke integer untuk menghindari kesalahan input harga (Human Error)
    protected $casts = [
        'movement_at' => 'datetime',
        'production_cost' => 'integer',
        'original_price' => 'integer',
        'final_price' => 'integer',
    ];

    public function variantSize()
    {
        return $this->belongsTo(VariantSize::class);
    }
    public function stockOpnameDetails()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }
}
