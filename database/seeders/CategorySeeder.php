<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Thời trang nam', 'Các mẫu quần áo nam trẻ trung, lịch sự và dễ phối đồ.', 'thoi-trang-nam.jpg'],
            ['Thời trang nữ', 'Trang phục nữ hiện đại, thanh lịch, phù hợp nhiều phong cách.', 'thoi-trang-nu.jpg'],
            ['Áo thun', 'Áo thun nam nữ basic, oversize, in họa tiết và thể thao.', 'ao-thun.jpg'],
            ['Áo sơ mi', 'Áo sơ mi công sở, sơ mi casual, sơ mi linen dành cho nam nữ.', 'ao-so-mi.jpg'],
            ['Quần jean', 'Quần jean ống đứng, slim fit, skinny, baggy và ống rộng.', 'quan-jean.jpg'],
            ['Váy đầm', 'Váy, đầm nữ đi chơi, công sở, dự tiệc và dạo phố.', 'vay-dam.jpg'],
            ['Áo khoác', 'Áo khoác bomber, denim, cardigan, blazer và hoodie.', 'ao-khoac.jpg'],
            ['Giày dép', 'Giày sneaker, sandal, giày lười, dép thời trang nam nữ.', 'giay-dep.jpg'],
            ['Túi xách - Balo', 'Túi xách, balo, ví, túi đeo chéo và túi tote.', 'tui-xach-balo.jpg'],
            ['Phụ kiện', 'Mũ, kính, thắt lưng, đồng hồ, khăn và trang sức thời trang.', 'phu-kien.jpg'],
            ['Đồ thể thao', 'Trang phục thể thao, gym, chạy bộ và phong cách năng động.', 'do-the-thao.jpg'],
            ['Đồ đôi', 'Áo đôi, set đồ cặp và phụ kiện đôi dành cho nam nữ.', 'do-doi.jpg'],
            ['Quần tây - Chân váy', 'Quần tây nam, quần âu nữ, chân váy công sở.', 'quan-tay-chan-vay.jpg'],
            ['Set đồ', 'Set áo quần phối sẵn, tiện lợi khi đi học, đi làm, đi chơi.', 'set-do.jpg'],
            ['Hàng mới về', 'Các sản phẩm thời trang mới cập nhật trong bộ sưu tập.', 'hang-moi-ve.jpg'],
        ];

        foreach ($categories as $item) {
            DB::table('categories')->insert([
                'catename' => $item[0],
                'slug' => Str::slug($item[0]),
                'description' => $item[1],
                'thumbnail' => $item[2],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}