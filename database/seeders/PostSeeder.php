<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['Cách phối đồ nam đơn giản nhưng vẫn lịch sự', 7, 'phoi-do-nam-lich-su.jpg', 'Áo polo, sơ mi trắng, quần jean tối màu và sneaker là các món dễ phối, phù hợp đi học, đi làm hoặc gặp bạn bè.'],
            ['Gợi ý phối đồ nữ đi chơi cuối tuần', 8, 'phoi-do-nu-cuoi-tuan.jpg', 'Bạn có thể chọn áo croptop với quần jean ống rộng hoặc váy hoa phối sandal để tạo phong cách trẻ trung.'],
            ['Top phụ kiện nên có trong tủ đồ', 9, 'phu-kien-nen-co.jpg', 'Mũ lưỡi trai, thắt lưng, túi đeo chéo, đồng hồ và kính mát giúp bộ trang phục có điểm nhấn hơn.'],
            ['Mẹo chọn size khi mua quần áo online', 4, 'chon-size-online.jpg', 'Nên đo chiều cao, cân nặng, vòng ngực, vòng eo và đối chiếu bảng size trước khi đặt hàng.'],
            ['Xu hướng thời trang basic dễ mặc', 2, 'thoi-trang-basic.jpg', 'Thời trang basic ưu tiên màu trung tính, kiểu dáng tối giản, dễ mặc và ít lỗi mốt.'],
            ['Cách bảo quản áo thun không bị giãn', 10, 'bao-quan-ao-thun.jpg', 'Nên giặt mặt trái, tránh nước nóng, phơi ngang vai áo và hạn chế sấy nhiệt cao.'],
            ['Phối blazer nữ sao cho trẻ trung', 8, 'phoi-blazer-nu.jpg', 'Blazer có thể phối với áo thun, croptop, quần jean hoặc chân váy để vừa thanh lịch vừa hiện đại.'],
            ['Các mẫu sneaker dễ phối cho nam nữ', 2, 'sneaker-de-phoi.jpg', 'Sneaker trắng, đen hoặc be là lựa chọn an toàn vì dễ kết hợp với quần jean, váy hoặc đồ thể thao.'],
            ['Gợi ý outfit đi học năng động', 1, 'outfit-di-hoc.jpg', 'Áo thun oversize, quần jean, balo và sneaker tạo nên outfit đơn giản nhưng năng động cho học sinh sinh viên.'],
            ['Kinh nghiệm mua túi xách online', 9, 'mua-tui-xach-online.jpg', 'Cần xem kỹ kích thước, chất liệu, ảnh thật và chính sách đổi trả trước khi mua túi xách online.'],
            ['Những màu quần áo dễ phối nhất', 2, 'mau-de-phoi.jpg', 'Trắng, đen, be, xám, xanh navy là các màu cơ bản, phù hợp nhiều dáng người và hoàn cảnh.'],
            ['Cách chọn quần jean theo dáng người', 4, 'chon-quan-jean.jpg', 'Người thích thoải mái có thể chọn jean ống rộng, người muốn gọn dáng có thể chọn slim fit hoặc straight fit.'],
        ];

        foreach ($posts as $item) {
            DB::table('posts')->insert([
                'title' => $item[0],
                'slug' => Str::slug($item[0]),
                'userid' => 1,
                'topic_id' => $item[1],
                'image' => $item[2],
                'content' => $item[3],
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}