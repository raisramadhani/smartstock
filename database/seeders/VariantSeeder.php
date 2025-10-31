<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Variant;

class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variants = [
            'Anemone',
            'RedPeach',
            'MiloLabu',
            'BlackGreen',
            'Coklat',
            'Mustard',
            'Cherry',
            'MaronBear',
            'Ungu',
            'YellFan',
            'Dongker',
            'MaroonTulip',
            'BlackMawar',
            'Cream',
            'ColdBlue',
            'PitaMaron',
            'BW',
            'Red',
            'Silver',
            'Peach',
            'CoklatMawar',
            'BlackRose',
            'HitamManis',
            'PitaUngu',
            'Pinkys',
            'Black',
            'Army',
            'Dusty',
            'Lime',
            'Lilac',
            'Teracota',
            'Purple',
            'Mocca',
            'Marun',
            'BlacForest',
            'BungaPink',
            'Blue',
            'Gold',
            'CuteNavy',
            'Matahari',
            'BabyPink',
            'Navy',
            'Dusty',
            'Yellow',
            'Milo',
            'GreenBotol',
            'Maron',
            'Grey',
            'Olive',
            'Black',
            'Lavender',
            'Black2',
            'MerahHati',
            'Hijau',
            'Lime',
            'FantaWhite',
            'StarFlower',
            'SageFlower',
            'Dusty',
            'BabyPink',
            'Marissa',
            'BlueFruity',
            'Navy',
            'Black',
            'Milo',
            'Burgundy',
            'WhiteGreen',
            'PeachRusa',
            'Navy',
            'SunGold',
            'Red',
            'Azalea',
            'DustyBuu',
            'LoveBuu',
            'Black',
            'AlmondLime',
            'Anemo',
            'Forest',
            'Hijau',
            'Cream',
            'Beruang',
            'MilkPink',
            'Donald',
            'KotakCherry',
            'GreenLight',
            'Uva',
            'Pinky',
            'BlackStrawberry',
            'LilacLove',
            'MaronPita',
            'Botol',
            'Matahari',
            'Black',
            'Puzzle',
            'Pink',
            'Sweet',
            'BabyFlowers',
            'PinkBunga',
            'BearKelinci',
            'YellowKelinci',
            'Black',
            'Maron',
            'Yellow',
            'Dusty',
            'Denim',
            'Army',
            'Ocean',
            'Pegagan',
        ];

        foreach ($variants as $name) {
            $exists = Variant::where('name', $name)->exists();
            if (!$exists) {
                Variant::create(['name' => $name]);
            }
        }
    }
}
