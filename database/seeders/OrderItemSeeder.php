<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $products = DB::table('products')
            ->select('id', 'price', 'discount_price')
            ->orderBy('id')
            ->get()
            ->keyBy('id');

        $productIds = $products->keys()->values()->toArray();

        $orders = DB::table('orders')
            ->select('id')
            ->orderBy('id')
            ->get();

        foreach ($orders as $index => $order) {
            $itemCount = 2 + ($index % 3);
            $total = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $productId = $productIds[($index * 7 + $j * 11) % count($productIds)];
                $product = $products[$productId];
                $quantity = 1 + (($index + $j) % 3);
                $price = $product->discount_price ?: $product->price;

                $total += $price * $quantity;

                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('orders')->where('id', $order->id)->update([
                'total_amount' => $total,
                'updated_at' => now(),
            ]);
        }
    }
}