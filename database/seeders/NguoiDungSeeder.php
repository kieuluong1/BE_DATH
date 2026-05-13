<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nguoi_dungs')->delete();
        DB::table('nguoi_dungs')->truncate();

        $rows = [];
        $rows[] = [
            'email' => "admin@dzhomestay.vn",
            'password' => Hash::make('admin123'),
            'ho_ten' => "Quan Tri Vien",
            'so_dien_thoai' => '0900000000',
            'dia_chi' => 'Da Nang',
            'anh_dai_dien' => 'https://i.pravatar.cc/150?img=66',
            'tinh_trang' => 1,
            'gioi_tinh' => 1,
            'is_admin' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];

       $rows = [
        [
            'email' => 'chu_home@gmail.com',
            'password' => Hash::make('123456'),
            'ho_ten' => 'Chủ Home',
            'so_dien_thoai' => '0900000001',
            'dia_chi' => 'Đà Nẵng',
            'anh_dai_dien' => 'https://i.pravatar.cc/150?img=11',
            'tinh_trang' => 1,
            'gioi_tinh' => 1,
            'is_admin' => 1, // chủ hệ thống
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'email' => 'luongkieu292004@gmail.com',
            'password' => Hash::make('123456'),
            'ho_ten' => 'Kieu Luong',
            'so_dien_thoai' => '0900000002',
            'dia_chi' => 'Đà Nẵng',
            'anh_dai_dien' => 'https://i.pravatar.cc/150?img=12',
            'tinh_trang' => 1,
            'gioi_tinh' => 1,
            'is_admin' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'email' => 'kieuvanhien1986@gmail.com',
            'password' => Hash::make('123456'),
            'ho_ten' => 'Kieu Van Hien',
            'so_dien_thoai' => '0900000003',
            'dia_chi' => 'Đà Nẵng',
            'anh_dai_dien' => 'https://i.pravatar.cc/150?img=13',
            'tinh_trang' => 1,
            'gioi_tinh' => 0,
            'is_admin' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];

    DB::table('nguoi_dungs')->insert($rows);
}
}
