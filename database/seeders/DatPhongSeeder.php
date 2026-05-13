<?php

namespace Database\Seeders;

use App\Models\NguoiDung;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatPhongSeeder extends Seeder
{
    public function run(): void
    {
        // XÓA THEO THỨ TỰ: child trước → parent sau
        // Đây là cách duy nhất để xóa data khi có FK constraints

        // 1. Xóa lịch sử đặt phòng (child của dat_phongs)
        DB::table('lich_su_dat_phongs')->delete();

        // 2. Xóa chi tiết đặt phòng (child của dat_phongs)
        DB::table('chi_tiet_dat_phongs')->delete();

        // 3. Xóa đặt phòng (parent) - KHÔNG DÙNG TRUNCATE!
        DB::table('dat_phongs')->delete();

        $users = NguoiDung::select('id')->get();
        if ($users->isEmpty()) {
            return;
        }

        $rows = [];
        for ($i = 1; $i <= 18; $i++) {
            $userId = $users[($i - 1) % $users->count()]->id;
            $rows[] = [
                'ma_dat_phong' => 'DZHS' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'id_khach_hang' => $userId,
                'so_nguoi_lon' => rand(1, 4),
                'so_tre_em' => rand(0, 2),
                'thanh_tien' => rand(900000, 6500000),
                'thanh_toan' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('dat_phongs')->insert($rows);
    }
}

