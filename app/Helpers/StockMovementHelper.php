<?php

namespace App\Helpers;

class StockMovementHelper
{
    public static function getTypes()
    {
        return [
            'sold' => [
                'label' => 'Terjual Harga Normal',
                'direction' => 'out',
            ],
            'sold_by_discount' => [
                'label' => 'Terjual Harga Diskon',
                'direction' => 'out',
            ],
            'sold_by_package_deal' => [
                'label' => 'Terjual Paket Hemat',
                'direction' => 'out',
            ],
            'sold_by_pre_order' => [
                'label' => 'Terjual Pre Order',
                'direction' => 'out',
            ],
            'sold_by_package_business' => [
                'label' => 'Terjual Paket Usaha',
                'direction' => 'out',
            ],
            'production_in' => [
                'label' => 'Produksi Masuk',
                'direction' => 'in',
            ],
            'return_in' => [
                'label' => 'Retur Masuk',
                'direction' => 'in',
            ],
            'adjustment' => [
                'label' => 'Stock Opname',
                'direction' => 'adjust',
            ],
        ];
    }

    public static function getStockMovementType($type)
    {
        return array_key_exists($type, self::getTypes()) ? $type : null;
    }


    public static function getLabel($type)
    {
        $types = self::getTypes();
        return $types[$type]['label'] ?? ucfirst($type);
    }

    public static function getDirection($type)
    {
        $types = self::getTypes();
        return $types[$type]['direction'] ?? null;
    }

    public static function isPositive($type)
    {
        return self::getDirection($type) === 'in';
    }

    public static function isNegative($type)
    {
        return self::getDirection($type) === 'out';
    }
}
