<?php

namespace App\Helpers;

class AssetHelper
{
    public static function unitOptions(): array
    {
        return [
            'yard' => 'Yard',
            'meter' => 'Meter',
            'roll' => 'Roll',
            'pcs'  => 'Pcs',
            'pack' => 'Pack',
            'box'  => 'Box',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'siap_digunakan' => [
                'label'            => 'Siap Digunakan',
                'active'           => false, // Status tidak tampil pada dashboard
                'buttonAvailable'  => true,
            ],
            'telah_digunakan' => [
                'label'             => 'Telah Digunakan',
                'active'            => false,
                'buttonAvailable'   => false,
            ],
            'dikembalikan' => [
                'label'             => 'Dikembalikan',
                'active'            => false,
                'buttonAvailable'   => false,
            ],
        ];
    }
}
