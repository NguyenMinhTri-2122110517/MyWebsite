<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['Uniqlo', 'Thương hiệu thời trang basic, tối giản, dễ mặc hằng ngày.', 'uniqlo.png'],
            ['Zara', 'Thương hiệu thời trang hiện đại, nhiều mẫu nam nữ theo xu hướng.', 'zara.png'],
            ['H&M', 'Thương hiệu thời trang phổ thông, đa dạng quần áo và phụ kiện.', 'hm.png'],
            ['Nike', 'Thương hiệu thể thao nổi tiếng với giày, áo và phụ kiện năng động.', 'nike.png'],
            ['Adidas', 'Thương hiệu thể thao, sneaker và thời trang lifestyle.', 'adidas.png'],
            ['Routine', 'Thương hiệu thời trang Việt Nam dành cho nam nữ hiện đại.', 'routine.png'],
            ['Yody', 'Thương hiệu thời trang Việt Nam với nhiều sản phẩm ứng dụng.', 'yody.png'],
            ['Canifa', 'Thương hiệu thời trang gia đình, áo thun, áo khoác và đồ basic.', 'canifa.png'],
            ['MLB', 'Thương hiệu streetwear nổi bật với mũ, áo, balo và giày.', 'mlb.png'],
            ['Levents', 'Local brand Việt Nam theo phong cách trẻ trung và năng động.', 'levents.png'],
            ['Coolmate', 'Thương hiệu thời trang nam basic, tiện dụng, giá dễ tiếp cận.', 'coolmate.png'],
            ['IVY Moda', 'Thương hiệu thời trang nữ công sở và dự tiệc thanh lịch.', 'ivy-moda.png'],
            ['Owen', 'Thương hiệu thời trang nam công sở, sơ mi, polo và quần tây.', 'owen.png'],
            ['Juno', 'Thương hiệu giày, túi xách và phụ kiện nữ.', 'juno.png'],
            ['Local Brand Việt', 'Nhóm sản phẩm local brand Việt đa phong cách.', 'local-brand-viet.png'],
        ];

        foreach ($brands as $item) {
            DB::table('brands')->insert([
                'brandname' => $item[0],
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