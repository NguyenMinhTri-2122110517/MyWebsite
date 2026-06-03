<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['Tin thời trang', 'Tin tức mới về thị trường thời trang nam nữ.'],
            ['Xu hướng mới', 'Các xu hướng phối đồ, màu sắc và chất liệu đang được yêu thích.'],
            ['Khuyến mãi', 'Thông tin giảm giá, flash sale và ưu đãi thành viên.'],
            ['Hướng dẫn chọn size', 'Mẹo chọn size áo quần, giày dép khi mua online.'],
            ['Tin thương hiệu', 'Cập nhật bộ sưu tập mới từ các thương hiệu thời trang.'],
            ['Sản phẩm mới', 'Giới thiệu các sản phẩm mới về cửa hàng.'],
            ['Phong cách nam', 'Gợi ý phối đồ nam đi học, đi làm và đi chơi.'],
            ['Phong cách nữ', 'Gợi ý phối đồ nữ thanh lịch, năng động và cá tính.'],
            ['Phụ kiện', 'Cách chọn túi, mũ, thắt lưng, đồng hồ và trang sức.'],
            ['Chăm sóc trang phục', 'Cách bảo quản, giặt ủi và giữ form quần áo.'],
        ];

        foreach ($topics as $item) {
            DB::table('topics')->insert([
                'name' => $item[0],
                'slug' => Str::slug($item[0]),
                'description' => $item[1],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}