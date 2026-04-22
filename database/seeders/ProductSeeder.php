<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Koshary',
                'description' => 'Authentic Egyptian Koshary',
                'image_url' => 'koshary.jpg',
                'base_price' => 25
            ],
            [
                'name' => 'Mahshi',
                'description' => 'Delicious stuffed vegetables',
                'image_url' => 'mahshi.jpg',
                'base_price' => 40
            ],
            [
                'name' => 'Molokhia',
                'description' => 'Homemade Molokhia with rice',
                'image_url' => 'molokhia.jpg',
                'base_price' => 30
            ]
        ]);
    }
}
