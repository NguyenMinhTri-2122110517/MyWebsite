<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['admin', 'Quản Trị Viên', 'tringuyen28082k4@gmail.com', 1, 'admin.jpg'],
            ['nhanvien01', 'Nguyễn Hoàng Nam', 'nam.nv@example.com', 1, 'nhanvien01.jpg'],
            ['nhanvien02', 'Trần Minh Anh', 'anh.nv@example.com', 1, 'nhanvien02.jpg'],
            ['khachhang01', 'Lê Thanh Huyền', 'huyen.le@example.com', 0, 'user01.jpg'],
            ['khachhang02', 'Phạm Quốc Bảo', 'bao.pham@example.com', 0, 'user02.jpg'],
            ['khachhang03', 'Võ Ngọc Linh', 'linh.vo@example.com', 0, 'user03.jpg'],
            ['khachhang04', 'Đặng Gia Hân', 'han.dang@example.com', 0, 'user04.jpg'],
            ['khachhang05', 'Bùi Đức Tài', 'tai.bui@example.com', 0, 'user05.jpg'],
            ['khachhang06', 'Hoàng Khánh Vy', 'vy.hoang@example.com', 0, 'user06.jpg'],
            ['khachhang07', 'Ngô Minh Khang', 'khang.ngo@example.com', 0, 'user07.jpg'],
        ];

        foreach ($users as $item) {
            DB::table('users')->insert([
                'username' => $item[0],
                'fullname' => $item[1],
                'email' => $item[2],
                'password' => Hash::make('abc123'),
                'thumbnail' => $item[4],
                'role' => $item[3],
                'remember_token' => null,
                'google_id' => null,
                'facebook_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}