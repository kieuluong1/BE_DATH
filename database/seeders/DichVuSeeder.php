<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DichVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dich_vus')->delete();
        DB::table('dich_vus')->truncate();
        DB::table('dich_vus')->insert(
            [
                [
                    'id' => 1,
                    'ten_dich_vu' => 'Wifi',
                    'icon' => 'wifi',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 2,
                    'ten_dich_vu' => 'Máy chiếu',
                    'icon' => 'tv-sharp',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 3,
                    'ten_dich_vu' => 'TV thông minh',
                    'icon' => 'tv',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 4,
                    'ten_dich_vu' => 'Loa bluetooth',
                    'icon' => 'barcode-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 5,
                    'ten_dich_vu' => 'Máy lạnh / Quạt máy',
                    'icon' => 'snow',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 6,
                    'ten_dich_vu' => 'Tắm Bồn',
                    'icon' => 'water-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 7,
                    'ten_dich_vu' => 'Giường Nệm',
                    'icon' => 'bed-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 8,
                    'ten_dich_vu' => 'Góc Check-in',
                    'icon' => 'camera-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 9,
                    'ten_dich_vu' => 'Bàn Trà',
                    'icon' => 'desk',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 10,
                    'ten_dich_vu' => 'Tủ lạnh mini',
                    'icon' => 'snow',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 11,
                    'ten_dich_vu' => 'Ấm Nước',
                    'icon' => 'cafe-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 12,
                    'ten_dich_vu' => 'Máy sấy tóc',
                    'icon' => 'eyedrop',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 13,
                    'ten_dich_vu' => 'Ghế lười',
                    'icon' => 'library-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 14,
                    'ten_dich_vu' => 'Gương toàn thân',
                    'icon' => 'journal',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 15,
                    'ten_dich_vu' => 'Combo cá nhân',
                    'icon' => 'list-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 16,
                    'ten_dich_vu' => 'Ban công riêng',
                    'icon' => 'sunny-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 17,
                    'ten_dich_vu' => 'Bếp mini',
                    'icon' => 'restaurant-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 18,
                    'ten_dich_vu' => 'Netflix miễn phí',
                    'icon' => 'logo-youtube',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 19,
                    'ten_dich_vu' => 'Đưa đón sân bay',
                    'icon' => 'car-outline',
                    'tinh_trang' => 1,
                ],
                [
                    'id' => 20,
                    'ten_dich_vu' => 'Thuê xe máy',
                    'icon' => 'bicycle-outline',
                    'tinh_trang' => 1,
                ]
            ]
        );
    }
}
