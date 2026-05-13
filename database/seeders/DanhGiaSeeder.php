<?php

namespace Database\Seeders;

use App\Models\DanhGia;
use App\Models\LichSuDanhGia;
use App\Models\NguoiDung;
use App\Models\Phong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhGiaSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks trước khi truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate bảng con trước (lich_su_danh_gias tham chiếu đến danh_gias)
        DB::table('lich_su_danh_gias')->truncate();
        // Rồi truncate bảng cha (danh_gias)
        DB::table('danh_gias')->truncate();

        // Enable lại foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $list_phong = Phong::select('id')->limit(20)->get();
        $users = NguoiDung::select('id')->get();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($list_phong as $phong) {
            $so_luong_review = rand(1, 3);
            for ($i = 0; $i < $so_luong_review; $i++) {
                $id_nguoi_dung = $users[array_rand($users->toArray())]->id;
                $review = DanhGia::create([
                    'id_phong' => $phong->id,
                    'id_nguoi_dung' => $id_nguoi_dung,
                    'so_sao' => rand(3, 5),
                    'noi_dung' => 'Phòng đẹp và sạch sẽ , chủ home thân thiện với tôi . Dịch vụ tốt và đầy đủ .',
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now(),
                ]);
                LichSuDanhGia::create([
                    'id_danh_gia' => $review->id,
                    'id_nguoi_dung' => $id_nguoi_dung,
                    'hanh_dong' => 'tao_moi',
                    'noi_dung_moi' => $review->noi_dung,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

