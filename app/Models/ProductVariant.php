<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;
    protected $fillable = ['product_id', 'variant_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }
    public function sizes()
    {
        return $this->hasMany(VariantSize::class, 'product_variant_id');
    }
    public function variantSizes()
    {
        return $this->hasMany(VariantSize::class);
    }
}
