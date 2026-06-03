<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['Bộ sưu tập thời trang hè', 'banner-thoi-trang-he.jpg', '/san-pham', 'home', 'Khám phá áo thun, váy, quần jean và phụ kiện mới nhất cho mùa hè.'],
            ['Ưu đãi phụ kiện thời trang', 'banner-phu-kien.jpg', '/san-pham?category=phu-kien', 'home', 'Giảm giá túi xách, mũ, thắt lưng, đồng hồ và balo thời trang.'],
            ['Phong cách công sở nam nữ', 'banner-cong-so.jpg', '/san-pham?style=cong-so', 'home', 'Gợi ý áo sơ mi, blazer, quần tây và chân váy phù hợp đi làm.'],
            ['Sneaker nam nữ mới về', 'banner-sneaker.jpg', '/san-pham?category=giay-dep', 'home', 'Các mẫu sneaker dễ phối đồ cho phong cách năng động hằng ngày.'],
            ['Local brand trẻ trung', 'banner-local-brand.jpg', '/san-pham?brand=local-brand-viet', 'home', 'Bộ sưu tập local brand Việt dành cho giới trẻ.'],
            ['Đồ đôi cho cặp đôi', 'banner-do-doi.jpg', '/san-pham?category=do-doi', 'home', 'Áo đôi, set đồ đôi và phụ kiện đôi dễ thương.'],
            ['Thời trang nữ thanh lịch', 'banner-thoi-trang-nu.jpg', '/san-pham?category=thoi-trang-nu', 'home', 'Đầm, váy, blazer, áo kiểu nữ phù hợp đi chơi và đi làm.'],
            ['Thời trang nam hiện đại', 'banner-thoi-trang-nam.jpg', '/san-pham?category=thoi-trang-nam', 'home', 'Áo polo, sơ mi, quần jean và áo khoác nam dễ phối.'],
            ['Flash sale cuối tuần', 'banner-flash-sale.jpg', '/san-pham?sale=1', 'home', 'Săn sản phẩm giảm giá trong chương trình flash sale cuối tuần.'],
            ['Hàng mới về mỗi tuần', 'banner-hang-moi-ve.jpg', '/san-pham?new=1', 'home', 'Cập nhật các mẫu mới theo xu hướng thời trang hiện nay.'],
        ];

        foreach ($banners as $index => $item) {
            DB::table('banners')->insert([
                'bannername' => $item[0],
                'slug' => Str::slug($item[0]),
                'thumbnail' => $item[1],
                'link' => $item[2],
                'position' => $item[3],
                'sort_order' => $index + 1,
                'description' => $item[4],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}