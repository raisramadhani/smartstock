<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\Variant;
use App\Models\VariantSize;
use Illuminate\Database\Seeder;

class DemoProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define products (nama produk)
        $products = [
            'Kiala',
            'Friska',
            'Fujia',
            'Anora',
            'Ziran',
            'Berlina',
            'Leondra',
            'Paula',
            'Sherly',
            'Silvia',
            'Ocha',
            'Alodi',
            'Liona',
            'Squary',
            'Zedena',
            'Seria',
            'Shina',
            'Davina',
            'Devira',
            'Aletta',
            'Sakura',
            'Kaiya',
            'Kamala',
            'Aurel',
            'Roseline',
            'Petty',
            'Lemia',
            'Siren',
            'Dera',
            'Keira',
            'Rosella',
            'Michel',
            'Asylla',
            'Aulia',
            'Salvia',
            'Cunda',
            'Ameliya',
            'Arsita',
            'Azania',
            'Retrina',
            'Lunar',
            'Velisha',
            'Agniya',
            'Astrid',
            'Karen',
            'Nadya',
            'Kashia',
            'Shania',
            'Pricila',
            'Laura',
            'Sofia',
            'Arista',
            'Mesya',
            'Varifa',
            'Ziya',
            'Syafana',
            'Mahira',
            'Yumna',
            'Dahlia',
            'Dianna',
            'Lilia',
            'Minirose',
            'Akasya',
            'Cantika',
            'Anggrek',
            'Safira',
            'Cheri',
            'Mustard',
            'Batika',
            'Casandra',
            'Nazla',
            'Vidya',
            'Prisila',
            'Emely',
            'Faluna',
            'Zavira',
            'Ertina',
            'Pavila',
            'Rosita',
            'Jasmine',
            'Arsy',
            'Hitam',
            'Rossa',
            'Azalea',
            'Tiara',
            'Valery',
            'Saskia',
            'Wilona',
            'Adisa',
            'Sakila',
            'Salima',
            'Vira',
            'Namira',
            'Shanum',
            'Jenna',
            'Black',
            'Nazila',
            'Yasmine',
            'Vania',
            'Citra',
            'Amela',
            'Dinari',
            'Raisa',
            'Zalma',
            'Viola',
            'Morra',
            'Kalila',
            'Erina',
            'Alysha',
            'Random',
            'Delisa',
            'Anaya',
            'Poppy',
            'Petty Pink',
            'Karen Maroon',
            'Amara'
        ];

        // Define variants (warna/tipe)
        $variants = [
            'Mustard',
            'Green',
            'Denim',
            'Teracota',
            'Hitam',
            'Blue',
            'Lemon',
            'Black',
            'Dalgona',
            'Mocca',
            'Navy',
            'Grey',
            'Zaitun',
            'Sage',
            'Pink',
            'Rosepink',
            'Maroon',
            'Toska',
            'Coco',
            'Coksu',
            'Dusty',
            'Cream',
            'Latte',
            'Bata',
            'Karamel',
            'Millo',
            'Creamy',
            'Ungu',
            'Black Grey',
            'Black Mocca',
            'BW',
            'Coffe',
            'Nude',
            'Burgundy',
            'Army',
            'Magenta',
            'Olive',
            'Alvocado',
            'Baby Blue',
            'Brick',
            'Dusty Pink',
            'Peach',
            'Hijau'
        ];

        // Define sizes dengan measurement
        $sizes = [
            ['name' => 'L LD 100cm', 'short' => 'L'],
            ['name' => 'XL LD 110cm', 'short' => 'XL'],
            ['name' => 'XXL LD 120-125cm', 'short' => 'XXL'],
            ['name' => 'XXXL', 'short' => 'XXXL'],
            ['name' => 'Allsize LD 120-130cm 130cm', 'short' => 'Allsize'],
            ['name' => 'Allsize LD 120-130cm 138-140cm', 'short' => 'Allsize'],
            ['name' => 'Allsize 130cm', 'short' => 'Allsize'],
            ['name' => 'Allsize 138-140cm', 'short' => 'Allsize'],
            ['name' => 'Size L Ld 100cm 130cm', 'short' => 'L'],
        ];

        // Create products
        $productModels = [];
        foreach ($products as $productName) {
            $productModels[$productName] = Product::firstOrCreate([
                'name' => $productName
            ]);
        }

        // Create variants
        $variantModels = [];
        foreach ($variants as $variantName) {
            $variantModels[$variantName] = Variant::firstOrCreate([
                'name' => $variantName
            ]);
        }

        // Create sizes
        $sizeModels = [];
        foreach ($sizes as $size) {
            $sizeModels[$size['name']] = Size::firstOrCreate([
                'name' => $size['name']
            ]);
        }

        // Helper function untuk generate harga random
        $generatePrice = function () {
            return rand(150000, 500000);
        };

        // Helper function untuk generate SKU
        $generateSKU = function ($product, $variant, $size) {
            $productCode = strtoupper(substr($product, 0, 3));
            $variantCode = strtoupper(substr($variant, 0, 3));
            $sizeCode = strtoupper(substr($size, 0, 2));
            return $productCode . '-' . $variantCode . '-' . $sizeCode . '-' . rand(100, 999);
        };

        // Data kombinasi produk yang sering muncul berdasarkan list Anda
        $popularCombinations = [
            ['product' => 'Kiala', 'variant' => 'Teracota', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Friska', 'variant' => 'Green', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Friska', 'variant' => 'Blue', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Friska', 'variant' => 'Rosepink', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Friska', 'variant' => 'Brick', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Fujia', 'variant' => 'Denim', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Fujia', 'variant' => 'Coco', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Fujia', 'variant' => 'Maroon', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Fujia', 'variant' => 'Coksu', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Anora', 'variant' => 'Hitam', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Kiala', 'variant' => 'Zaitun', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Paula', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Ziran', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Ocha', 'variant' => 'Black', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Ocha', 'variant' => 'Lemon', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Ocha', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Aletta', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Aletta', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Liona', 'variant' => 'Grey', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Liona', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Liona', 'variant' => 'Bata', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Liona', 'variant' => 'Dalgona', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Liona', 'variant' => 'Toska', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Squary', 'variant' => 'Black Mocca', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Leondra', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Leondra', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Kaiya', 'variant' => 'Hitam', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Kaiya', 'variant' => 'Maroon', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Kaiya', 'variant' => 'Mocca', 'sizes' => ['L LD 100cm', 'XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Kamala', 'variant' => 'Navy', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Davina', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Devira', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Rosella', 'variant' => 'Pink', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Silvia', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Shina', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Asylla', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Alodi', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Agniya', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Ameliya', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Ameliya', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Ameliya', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Ameliya', 'variant' => 'Dusty Pink', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Cunda', 'variant' => 'Sage', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Cunda', 'variant' => 'Bata', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Cunda', 'variant' => 'Latte', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Cunda', 'variant' => 'Creamy', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Salvia', 'variant' => 'Sage', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Salvia', 'variant' => 'Pink', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Salvia', 'variant' => 'Hitam', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Salvia', 'variant' => 'Cream', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Salvia', 'variant' => 'Mocca', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Aurel', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Aurel', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Aurel', 'variant' => 'Alvocado', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Aurel', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Roseline', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Roseline', 'variant' => 'Pink', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Roseline', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Wilona', 'variant' => 'Hitam', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Alysha', 'variant' => 'Black Grey', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Alysha', 'variant' => 'Black Mocca', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Pricila', 'variant' => 'Cream', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Michel', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Nadya', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Nadya', 'variant' => 'Karamel', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Nadya', 'variant' => 'Milo', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Nadya', 'variant' => 'Sage', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Kashia', 'variant' => 'Millo', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Kashia', 'variant' => 'Sage', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Kashia', 'variant' => 'Black', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Syafana', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Syafana', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Dera', 'variant' => 'Dusty', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Dera', 'variant' => 'Grey', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Dera', 'variant' => 'Blue', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Dera', 'variant' => 'Baby Blue', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Dera', 'variant' => 'Moca', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Velisha', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Astrid', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Cantika', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Anggrek', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Safira', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Dahlia', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Mahira', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Nazila', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Yasmine', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Allsize 138-140cm']],
            ['product' => 'Shanum', 'variant' => 'Cream', 'sizes' => ['Allsize 138-140cm']],
            ['product' => 'Jenna', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm', 'Size L Ld 100cm 130cm']],
            ['product' => 'Zavira', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Laura', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Laura', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Laura', 'variant' => 'Creamy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Laura', 'variant' => 'Pink', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Sofia', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Sofia', 'variant' => 'Milo', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Ziya', 'variant' => 'Mustard', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Ziya', 'variant' => 'Ungu', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Sakila', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Sakila', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Sakila', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Petty', 'variant' => 'Black', 'sizes' => ['XL LD 110cm', 'XXXL']],
            ['product' => 'Petty', 'variant' => 'Maroon', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Petty', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Petty Pink', 'variant' => 'Pink', 'sizes' => ['XXXL']],
            ['product' => 'Lemia', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm', 'XXXL']],
            ['product' => 'Lemia', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Varifa', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Varifa', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Varifa', 'variant' => 'Burgundy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Azania', 'variant' => 'Hitam', 'sizes' => ['L LD 100cm', 'XL LD 110cm']],
            ['product' => 'Arista', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Arista', 'variant' => 'BW', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Vidya', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Vania', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Faluna', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Faluna', 'variant' => 'Sage', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Faluna', 'variant' => 'Nude', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Dianna', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Minirose', 'variant' => 'Navy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Minirose', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Akasya', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Akasya', 'variant' => 'Burgudy', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Casandra', 'variant' => 'Coffe', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Namira', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm', 'XXL LD 120-125cm']],
            ['product' => 'Emely', 'variant' => 'Mocca', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Emely', 'variant' => 'Hitam', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Kalila', 'variant' => 'Black Grey', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Erina', 'variant' => 'Black', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Salima', 'variant' => 'Cream', 'sizes' => ['Size L Ld 100cm 130cm']],
            ['product' => 'Vira', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Poppy', 'variant' => 'Black', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Poppy', 'variant' => 'Hitam', 'sizes' => ['XXXL']],
            ['product' => 'Delisa', 'variant' => 'Denim', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Anaya', 'variant' => 'Peach', 'sizes' => ['XXXL']],
            ['product' => 'Saskia', 'variant' => 'Navy', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Valery', 'variant' => 'Burgundy', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Tiara', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Rosita', 'variant' => 'Black Army', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Rosita', 'variant' => 'Black Magenta', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Rosita', 'variant' => 'Olive', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Rossa', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Pavila', 'variant' => 'Peach', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Jasmine', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Arsy', 'variant' => 'Mocca', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Arsy', 'variant' => 'Black', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Arsy', 'variant' => 'Sage', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Azalea', 'variant' => 'Army', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Viola', 'variant' => 'Cream', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Morra', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Zalma', 'variant' => 'Cream', 'sizes' => ['Size L Ld 100cm 130cm']],
            ['product' => 'Adisa', 'variant' => 'Grey', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Raisa', 'variant' => 'Hijau', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Amara', 'variant' => 'Black Magenta', 'sizes' => ['Allsize 130cm']],
            ['product' => 'Karen', 'variant' => 'Maroon', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Tania', 'variant' => 'Cream', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Batika', 'variant' => 'Cream', 'sizes' => ['XXXL']],
            ['product' => 'Mesya', 'variant' => 'Cream', 'sizes' => ['XXXL']],
            ['product' => 'Dinari', 'variant' => 'Cream', 'sizes' => ['XXXL']],
            ['product' => 'Zedena', 'variant' => 'Cream', 'sizes' => ['XXL LD 120-125cm', 'XXXL']],
            ['product' => 'Seria', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Retrina', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Lunar', 'variant' => 'Mustard', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Mustard', 'variant' => 'Mustard', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Arsita', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Ertina', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Yumna', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Lilia', 'variant' => 'Sage', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Siren', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Keira', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Cheri', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Nazla', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Citra', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Amela', 'variant' => 'Hitam', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Prisila', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Shania', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Aulia', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Karen', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Berlina', 'variant' => 'Cream', 'sizes' => ['XXXL']],
            ['product' => 'Sakura', 'variant' => 'Pink', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Black', 'variant' => 'Black', 'sizes' => ['XL LD 110cm']],
            ['product' => 'Hitam', 'variant' => 'Hitam', 'sizes' => ['XXL LD 120-125cm']],
            ['product' => 'Random', 'variant' => 'Cream', 'sizes' => ['XL LD 110cm']],
        ];

        // Create product variants dan variant sizes
        foreach ($popularCombinations as $combination) {
            $product = $productModels[$combination['product']] ?? null;
            $variant = $variantModels[$combination['variant']] ?? null;

            if (!$product || !$variant) {
                continue;
            }

            // Create product variant
            $productVariant = ProductVariant::firstOrCreate([
                'product_id' => $product->id,
                'variant_id' => $variant->id,
            ]);

            // Create variant sizes for each size in the combination
            foreach ($combination['sizes'] as $sizeName) {
                $size = $sizeModels[$sizeName] ?? null;

                if (!$size) {
                    continue;
                }

                $productionCost = $generatePrice() * 0.6; // 60% dari harga jual
                $sellingPrice = $generatePrice();

                VariantSize::firstOrCreate([
                    'product_variant_id' => $productVariant->id,
                    'size_id' => $size->id,
                ], [
                    'sku' => $generateSKU($product->name, $variant->name, $size->name),
                    'minimum_stock' => rand(5, 20),
                    'current_stock' => rand(0, 50),
                    'production_cost' => $productionCost,
                    'selling_price' => $sellingPrice,
                    'barcode' => null,
                ]);
            }
        }

        $this->command->info('Demo product seeder completed successfully!');
        $this->command->info('Created ' . count($productModels) . ' products');
        $this->command->info('Created ' . count($variantModels) . ' variants');
        $this->command->info('Created ' . count($sizeModels) . ' sizes');
    }
}
