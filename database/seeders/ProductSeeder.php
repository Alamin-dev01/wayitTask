<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['name' => 'Product A', 'sku' => 'PRODA', 'price' => 1000],
            ['name' => 'Product B', 'sku' => 'PRODB', 'price' => 1500],
            ['name' => 'Product C', 'sku' => 'PRODC', 'price' => 2000],
            ['name' => 'Product D', 'sku' => 'PRODD', 'price' => 2500],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
