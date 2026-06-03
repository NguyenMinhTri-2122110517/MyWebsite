<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $products = DB::table('products')
            ->select('id', 'proname')
            ->orderBy('id')
            ->get();

        foreach ($products as $product) {
            $slug = Str::slug($product->proname . '-' . $product->id);

            for ($i = 1; $i <= 4; $i++) {
                DB::table('product_images')->insert([
                    'product_id' => $product->id,
                    'image' => $slug . '-' . $i . '.jpg',
                    'sort' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}