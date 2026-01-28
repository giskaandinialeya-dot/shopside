<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample products with realistic data
        $products = [
            [
                'name' => 'Kulkas 2 Pintu Samsung',
                'description' => 'Kulkas 2 pintu dengan kapasitas besar dan teknologi inverter',
                'price' => 4500000,
                'stock' => 10,
            ],
            [
                'name' => 'Mesin Cuci LG 8kg',
                'description' => 'Mesin cuci front loading dengan berbagai program pencucian',
                'price' => 3200000,
                'stock' => 15,
            ],
            [
                'name' => 'TV LED 43 inch Sony',
                'description' => 'Smart TV dengan resolusi Full HD dan Android TV',
                'price' => 5500000,
                'stock' => 8,
            ],
            [
                'name' => 'AC 1 PK Daikin',
                'description' => 'Air conditioner dengan teknologi inverter hemat energi',
                'price' => 4000000,
                'stock' => 12,
            ],
            [
                'name' => 'Laptop Asus VivoBook',
                'description' => 'Laptop dengan processor Intel Core i5 dan RAM 8GB',
                'price' => 7500000,
                'stock' => 6,
            ],
            [
                'name' => 'Smartphone Samsung Galaxy A54',
                'description' => 'Smartphone dengan kamera 50MP dan layar AMOLED',
                'price' => 5000000,
                'stock' => 20,
            ],
            [
                'name' => 'Kompor Gas Rinnai 2 Tungku',
                'description' => 'Kompor gas dengan sistem keamanan ganda',
                'price' => 1200000,
                'stock' => 25,
            ],
            [
                'name' => 'Rice Cooker Miyako 1.8L',
                'description' => 'Rice cooker dengan lapisan anti lengket',
                'price' => 350000,
                'stock' => 30,
            ],
            [
                'name' => 'Blender Philips',
                'description' => 'Blender dengan 5 kecepatan dan pisau stainless steel',
                'price' => 450000,
                'stock' => 18,
            ],
            [
                'name' => 'Setrika Uap Philips',
                'description' => 'Setrika uap dengan teknologi anti kerak',
                'price' => 550000,
                'stock' => 22,
            ],
            [
                'name' => 'Kipas Angin Miyako',
                'description' => 'Kipas angin berdiri dengan remote control',
                'price' => 400000,
                'stock' => 15,
            ],
            [
                'name' => 'Dispenser Sanken',
                'description' => 'Dispenser air panas dan dingin',
                'price' => 1100000,
                'stock' => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
