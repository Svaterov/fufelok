<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'title' => 'Toyota Camry',
            'description' => 'Комфортный седан для города',
            'price' => 2500000,
            'type' => 'car',
            'brand' => 'Toyota',
            'model' => 'Camry',
            'year' => 2023
        ]);

        Product::create([
            'title' => 'Honda CBR 600',
            'description' => 'Спортивный мотоцикл',
            'price' => 800000,
            'type' => 'motorcycle',
            'brand' => 'Honda',
            'model' => 'CBR 600',
            'year' => 2022
        ]);
    }
}