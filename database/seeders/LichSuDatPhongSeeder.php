<?php

namespace Database\Seeders;

use App\Models\DatPhong;
use App\Models\LichSuDatPhong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LichSuDatPhongSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lich_su_dat_phongs')->delete();
        DB::table('lich_su_dat_phongs')->truncate();

        $list_dat_phong = DatPhong::select('id', 'id_khach_hang')->limit(20)->get();
        foreach ($list_dat_phong as $item) {
            LichSuDatPhong::create([
                'id_dat_phong' => $item->id,
                'id_nguoi_dung' => $item->id_khach_hang,
                'trang_thai' => 'da_tao_don',
                'ghi_chu' => 'Đơn đặt phòng được tạo tự động từ seeder.',
                'created_at' => now()->subDays(rand(2, 20)),
                'updated_at' => now()->subDays(rand(1, 10)),
            ]);

            if (rand(0, 1) === 1) {
                LichSuDatPhong::create([
                    'id_dat_phong' => $item->id,
                    'id_nguoi_dung' => $item->id_khach_hang,
                    'trang_thai' => 'da_thanh_toan',
                    'ghi_chu' => 'Thanh toán thành công qua QR.',
                    'created_at' => now()->subDays(rand(0, 5)),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

