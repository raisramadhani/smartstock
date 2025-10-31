<?php

namespace App\Observers;

use App\Models\VariantSize;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class VariantSizeObserver
{
    /**
     * Handle the VariantSize "created" event.
     */
    public function created(VariantSize $variantSize): void
    {
        if (empty($variantSize->barcode)) {
            $existingBarcodes = VariantSize::pluck('barcode')->map(function ($barcode) {
                return (int)$barcode;
            })->toArray();

            // Buat set dari barcode yang ada untuk pencarian yang lebih cepat.
            $existingBarcodeSet = array_flip($existingBarcodes);
            $maxBarcodeValue = 99999;
            $foundBarcode = null;

            // Coba cari dari MAX()+1 dulu karena seringkali lebih cepat
            $lastBarcodeInt = empty($existingBarcodes) ? 0 : max($existingBarcodes);
            $nextSequential = $lastBarcodeInt + 1;

            if ($nextSequential <= $maxBarcodeValue && !isset($existingBarcodeSet[$nextSequential])) {
                $foundBarcode = $nextSequential;
            } else {
                // Jika MAX()+1 gagal, baru cari dari awal
                for ($i = 1; $i <= $maxBarcodeValue; $i++) {
                    if (!isset($existingBarcodeSet[$i])) {
                        $foundBarcode = $i; // Temukan nomor kosong pertama
                        break;
                    }
                }
            }


            if ($foundBarcode) {
                $variantSize->barcode = str_pad($foundBarcode, 5, '0', STR_PAD_LEFT);
                Log::info("Generated barcode (optimized gap filling): {$variantSize->barcode}");
            } else {
                $finalErrorMessage = "GAGAL TOTAL: Semua slot barcode 5 digit sudah terisi penuh (berdasarkan pengecekan di memory).";
                Log::critical($finalErrorMessage);
                throw new \Exception($finalErrorMessage);
            }

            $variantSize->saveQuietly();
        }
    }


    /**
     * Handle the VariantSize "updated" event.
     */
    public function updated(VariantSize $variantSize): void
    {
        //
    }

    /**
     * Handle the VariantSize "deleted" event.
     */
    public function deleted(VariantSize $variantSize): void
    {
        //
    }

    /**
     * Handle the VariantSize "restored" event.
     */
    public function restored(VariantSize $variantSize): void
    {
        //
    }

    /**
     * Handle the VariantSize "force deleted" event.
     */
    public function forceDeleted(VariantSize $variantSize): void
    {
        //
    }
}
