<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Nguyễn Thanh Mai', '0901000001', 'mai.nguyen@example.com', '12 Nguyễn Trãi, Quận 1, TP.HCM'],
            ['Trần Quốc Huy', '0901000002', 'huy.tran@example.com', '25 Lê Lợi, Quận 3, TP.HCM'],
            ['Lê Minh Thư', '0901000003', 'thu.le@example.com', '88 Cách Mạng Tháng 8, Quận 10, TP.HCM'],
            ['Phạm Gia Bảo', '0901000004', 'bao.pham@example.com', '15 Võ Văn Ngân, TP. Thủ Đức'],
            ['Võ Khánh Linh', '0901000005', 'linh.vo@example.com', '34 Nguyễn Văn Cừ, Quận 5, TP.HCM'],
            ['Đặng Hoàng Phúc', '0901000006', 'phuc.dang@example.com', '19 Phan Đình Phùng, Phú Nhuận, TP.HCM'],
            ['Bùi Ngọc Hân', '0901000007', 'han.bui@example.com', '60 Trường Chinh, Tân Bình, TP.HCM'],
            ['Hoàng Minh Khang', '0901000008', 'khang.hoang@example.com', '73 Âu Cơ, Tân Phú, TP.HCM'],
            ['Ngô Bảo Trân', '0901000009', 'tran.ngo@example.com', '21 Nguyễn Thị Minh Khai, Quận 1, TP.HCM'],
            ['Đỗ Đức Anh', '0901000010', 'anh.do@example.com', '101 Hai Bà Trưng, Quận 3, TP.HCM'],
            ['Huỳnh Yến Nhi', '0901000011', 'nhi.huynh@example.com', '40 Lý Thường Kiệt, Quận 10, TP.HCM'],
            ['Mai Tuấn Kiệt', '0901000012', 'kiet.mai@example.com', '62 Điện Biên Phủ, Bình Thạnh, TP.HCM'],
            ['Phan Hà My', '0901000013', 'my.phan@example.com', '8 Nguyễn Kiệm, Gò Vấp, TP.HCM'],
            ['Tạ Quang Vinh', '0901000014', 'vinh.ta@example.com', '56 Lê Văn Việt, TP. Thủ Đức'],
            ['Cao Thảo Vy', '0901000015', 'vy.cao@example.com', '29 Pasteur, Quận 1, TP.HCM'],
            ['Lâm Nhật Minh', '0901000016', 'minh.lam@example.com', '11 Hoàng Diệu, Quận 4, TP.HCM'],
            ['Châu Kim Ngân', '0901000017', 'ngan.chau@example.com', '90 Nguyễn Oanh, Gò Vấp, TP.HCM'],
            ['Trịnh Phương Nam', '0901000018', 'nam.trinh@example.com', '7 Nguyễn Văn Linh, Quận 7, TP.HCM'],
            ['Đinh Lan Anh', '0901000019', 'lananh.dinh@example.com', '17 Tô Hiến Thành, Quận 10, TP.HCM'],
            ['Vương Đức Tín', '0901000020', 'tin.vuong@example.com', '44 Kha Vạn Cân, TP. Thủ Đức'],
        ];

        foreach ($customers as $item) {
            DB::table('customers')->insert([
                'fullname' => $item[0],
                'phone' => $item[1],
                'email' => $item[2],
                'address' => $item[3],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}