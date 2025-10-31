<?php

namespace App\Helpers;

class SoldToHelper
{
    public static function soldOptions(): array
    {
        return [
            'shopee' => 'Shopee',
            'tiktok'  => 'Tiktok',
            // 'tokopedia' => 'Tokopedia',
        ];
    }

    public static function getDefaultOption(): string
    {
        return 'tiktok';
    }
}
