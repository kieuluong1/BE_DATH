<?php

namespace Database\Seeders;

use App\Models\DatPhong;
use App\Models\Phong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietDatPhongSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chi_tiet_dat_phongs')->delete();
        DB::table('chi_tiet_dat_phongs')->truncate();

        $bookings = DatPhong::select('id', 'id_khach_hang')->get();
        $rooms = Phong::select('id', 'gia_phong', 'gia_khuyen_mai')->get();
        if ($bookings->isEmpty() || $rooms->isEmpty()) {
            return;
        }

        $rows = [];
        foreach ($bookings as $index => $booking) {
            $room = $rooms[$index % $rooms->count()];
            $start = now()->subDays(rand(1, 20));
            $nights = rand(1, 3);
            $end = (clone $start)->addDays($nights);
            $price = $room->gia_khuyen_mai > 0 ? $room->gia_khuyen_mai : $room->gia_phong;

            $rows[] = [
                'id_phong' => $room->id,
                'id_dat_phong' => $booking->id,
                'id_nguoi_dung' => $booking->id_khach_hang,
                'ngay_den' => $start->format('Y-m-d'),
                'ngay_di' => $end->format('Y-m-d'),
                'gia_phong' => $price * $nights,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('chi_tiet_dat_phongs')->insert($rows);
    }
}

