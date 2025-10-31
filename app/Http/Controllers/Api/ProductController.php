<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\VariantSize;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $variants = VariantSize::query()
            ->with([
                'size',
                'productVariant',
                'productVariant.product',
                'productVariant.variant',
            ])
            ->get();

        return $variants->map(function ($vs) {
            $sizeName = $vs?->size?->name ?? null;
            $productName = $vs?->productVariant?->product?->name ?? null;
            $variantName = $vs?->productVariant?->variant?->name ?? null;

            return [
                'id' => $vs->id,
                'barcode' => $vs->barcode,
                'name' => trim("{$productName} {$variantName} {$sizeName}"),
                'size_name' => $sizeName,
                'price' => $vs->selling_price,
                'product_name' => $productName,
                'variant_name' => $variantName,
            ];
        });
    }
}
