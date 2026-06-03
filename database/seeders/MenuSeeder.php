<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $homeId = DB::table('menus')->insertGetId([
            'name' => 'Trang chủ',
            'link' => '/',
            'type' => 'custom',
            'parent_id' => null,
            'position' => 'mainmenu',
            'sort_order' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $productId = DB::table('menus')->insertGetId([
            'name' => 'Tất cả sản phẩm',
            'link' => '/san-pham',
            'type' => 'custom',
            'parent_id' => null,
            'position' => 'mainmenu',
            'sort_order' => 2,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $postId = DB::table('menus')->insertGetId([
            'name' => 'Tất cả bài viết',
            'link' => '/bai-viet',
            'type' => 'custom',
            'parent_id' => null,
            'position' => 'mainmenu',
            'sort_order' => 3,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $menus = [
            ['Thời trang nam', '/san-pham?category=thoi-trang-nam', 'category', $productId, 'mainmenu', 1],
            ['Thời trang nữ', '/san-pham?category=thoi-trang-nu', 'category', $productId, 'mainmenu', 2],
            ['Giày dép', '/san-pham?category=giay-dep', 'category', $productId, 'mainmenu', 3],
            ['Túi xách - Balo', '/san-pham?category=tui-xach-balo', 'category', $productId, 'mainmenu', 4],
            ['Phụ kiện', '/san-pham?category=phu-kien', 'category', $productId, 'mainmenu', 5],
            ['Tin thời trang', '/bai-viet?topic=tin-thoi-trang', 'topic', $postId, 'mainmenu', 1],
            ['Hướng dẫn chọn size', '/bai-viet?topic=huong-dan-chon-size', 'topic', $postId, 'mainmenu', 2],
            ['Khuyến mãi', '/bai-viet?topic=khuyen-mai', 'topic', $postId, 'mainmenu', 3],
            ['Giới thiệu', '/gioi-thieu', 'page', null, 'footermenu', 1],
            ['Chính sách đổi trả', '/chinh-sach-doi-tra', 'page', null, 'footermenu', 2],
            ['Chính sách vận chuyển', '/chinh-sach-van-chuyen', 'page', null, 'footermenu', 3],
            ['Liên hệ', '/lien-he', 'custom', null, 'mainmenu', 4],
        ];

        foreach ($menus as $item) {
            DB::table('menus')->insert([
                'name' => $item[0],
                'link' => $item[1],
                'type' => $item[2],
                'parent_id' => $item[3],
                'position' => $item[4],
                'sort_order' => $item[5],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}