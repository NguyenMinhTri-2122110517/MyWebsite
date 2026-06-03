<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Áo thun nam cổ tròn', 3, [1, 6, 8, 10, 11, 15], 199000, 349000],
            ['Áo thun nữ form rộng', 3, [1, 2, 3, 10, 15], 189000, 329000],
            ['Áo polo nam basic', 1, [6, 7, 8, 11, 13], 299000, 499000],
            ['Áo sơ mi nam công sở', 4, [1, 6, 7, 13], 349000, 699000],
            ['Áo sơ mi nữ tay dài', 4, [2, 3, 7, 12], 329000, 629000],
            ['Quần jean nam slim fit', 5, [1, 2, 6, 7, 11], 499000, 899000],
            ['Quần jean nữ ống rộng', 5, [1, 2, 3, 12], 499000, 899000],
            ['Đầm nữ dáng xòe', 6, [2, 3, 12, 14], 459000, 990000],
            ['Chân váy chữ A nữ', 13, [2, 3, 12, 14], 299000, 599000],
            ['Áo khoác bomber unisex', 7, [4, 5, 9, 10, 15], 590000, 1190000],
            ['Áo blazer nữ form rộng', 7, [2, 3, 12], 790000, 1490000],
            ['Hoodie nỉ unisex', 7, [4, 5, 9, 10, 15], 490000, 890000],
            ['Giày sneaker nam', 8, [4, 5, 9], 990000, 2490000],
            ['Giày sneaker nữ', 8, [4, 5, 14], 890000, 2290000],
            ['Sandal nữ quai mảnh', 8, [3, 14], 399000, 899000],
            ['Túi xách nữ mini', 9, [2, 3, 14], 590000, 1390000],
            ['Balo thời trang unisex', 9, [9, 10, 15], 490000, 1290000],
            ['Mũ lưỡi trai unisex', 10, [4, 5, 9, 15], 199000, 590000],
            ['Thắt lưng da nam', 10, [6, 11, 13], 299000, 790000],
            ['Đồng hồ thời trang nữ', 10, [14, 15], 690000, 1790000],
            ['Quần short kaki nam', 1, [6, 7, 8, 11], 299000, 590000],
            ['Quần tây nam công sở', 13, [6, 7, 13], 499000, 990000],
            ['Set áo croptop và chân váy', 14, [2, 3, 12], 590000, 1290000],
            ['Bộ đồ thể thao nam nữ', 11, [4, 5, 7, 8], 490000, 1190000],
            ['Áo đôi nam nữ', 12, [1, 7, 10, 15], 390000, 790000],
        ];

        $colors = ['trắng', 'đen', 'xám', 'be', 'xanh navy', 'xanh denim', 'nâu', 'hồng pastel', 'kem', 'xanh rêu'];
        $materials = ['cotton', 'linen', 'kaki', 'denim', 'nỉ', 'lụa mềm', 'poly co giãn', 'da PU', 'vải thun lạnh', 'twill'];
        $styles = ['basic', 'regular fit', 'oversize', 'slim fit', 'streetwear', 'công sở', 'casual', 'minimal', 'trẻ trung', 'thanh lịch'];

        $count = 0;

        foreach ($types as $typeIndex => $type) {
            foreach ($colors as $colorIndex => $color) {
                if ($count >= 200) {
                    break 2;
                }

                $count++;

                $material = $materials[($count + $typeIndex) % count($materials)];
                $style = $styles[($count + $colorIndex) % count($styles)];
                $brandIds = $type[2];
                $brandId = $brandIds[$count % count($brandIds)];

                $basePrice = $type[3] + (($count * 37000) % ($type[4] - $type[3] + 1));
                $price = (int) (round($basePrice / 10000) * 10000);

                $discountPrice = null;

                if ($count % 3 === 0) {
                    $discountPrice = (int) (round(($price * 0.85) / 10000) * 10000);
                } elseif ($count % 7 === 0) {
                    $discountPrice = (int) (round(($price * 0.9) / 10000) * 10000);
                }

                $name = $type[0] . ' màu ' . $color . ' ' . $style;
                $slug = Str::slug($name . '-' . $count);

                DB::table('products')->insert([
                    'proname' => $name,
                    'cateid' => $type[1],
                    'brandid' => $brandId,
                    'slug' => $slug,
                    'price' => $price,
                    'discount_price' => $discountPrice,
                    'image' => $slug . '.jpg',
                    'description' => $name . ', chất liệu ' . $material . ', phù hợp đi học, đi làm, đi chơi hoặc phối đồ hằng ngày. Sản phẩm có form đẹp, dễ mặc và dễ kết hợp với nhiều phụ kiện thời trang.',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}