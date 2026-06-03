<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'processing', 'shipping', 'completed', 'cancelled'];
        $paymentMethods = ['COD', 'VNPAY', 'MOMO', 'BANK_TRANSFER'];
        $paymentStatuses = ['unpaid', 'paid'];

        for ($i = 1; $i <= 20; $i++) {
            DB::table('orders')->insert([
                'customer_id' => $i,
                'user_id' => ($i % 7) + 4,
                'order_code' => 'DH' . date('Ymd') . str_pad($i, 4, '0', STR_PAD_LEFT),
                'total_amount' => 0,
                'status' => $statuses[$i % count($statuses)],
                'payment_method' => $paymentMethods[$i % count($paymentMethods)],
                'payment_status' => $paymentStatuses[$i % count($paymentStatuses)],
                'note' => $i % 2 === 0 ? 'Giao giờ hành chính, gọi trước khi giao.' : 'Khách muốn kiểm tra hàng trước khi nhận.',
                'created_at' => now()->subDays(20 - $i),
                'updated_at' => now()->subDays(20 - $i),
            ]);
        }
    }
}