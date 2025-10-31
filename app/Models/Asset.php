<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $table = 'assets';

    protected $fillable = [
        'asset_code',
        'name',
        'description',
        'quantity',
        'unit',
        'status',
        'supplier',
        'purchase_date',
        'purchase_price',
        'total_purchase_price',
    ];
    protected $casts = [
        'purchase_date' => 'datetime',
        'purchase_price' => 'integer',
        'total_purchase_price' => 'integer',
    ];

    public function details()
    {
        return $this->hasMany(AssetMovement::class);
    }
}
