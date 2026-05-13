<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAccountSeeder extends Seeder
{
    public function run(): void
    {
        NguoiDung::updateOrCreate(
            ['email' => 'admin@dzhomestay.vn'],
            [
                'password' => Hash::make('admin123'),
                'ho_ten' => 'Quan Tri Vien',
                'so_dien_thoai' => '0900000000',
                'dia_chi' => 'Da Nang',
                'anh_dai_dien' => 'https://i.pravatar.cc/150?img=66',
                'tinh_trang' => 1,
                'gioi_tinh' => 1,
                'is_admin' => 1,
            ]
        );
    }
}

