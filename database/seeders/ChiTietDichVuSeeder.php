<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChiTietDichVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('chi_tiet_dich_vus')->delete();
        DB::table('chi_tiet_dich_vus')->truncate();
        DB::table('chi_tiet_dich_vus')->insert(
            [
                ['id_loai_phong' => 1, 'id_dich_vu' => 1],
                ['id_loai_phong' => 1, 'id_dich_vu' => 3],
                ['id_loai_phong' => 1, 'id_dich_vu' => 5],
                ['id_loai_phong' => 1, 'id_dich_vu' => 7],
                ['id_loai_phong' => 1, 'id_dich_vu' => 10],
                ['id_loai_phong' => 1, 'id_dich_vu' => 11],

                ['id_loai_phong' => 2, 'id_dich_vu' => 1],
                ['id_loai_phong' => 2, 'id_dich_vu' => 2],
                ['id_loai_phong' => 2, 'id_dich_vu' => 3],
                ['id_loai_phong' => 2, 'id_dich_vu' => 5],
                ['id_loai_phong' => 2, 'id_dich_vu' => 6],
                ['id_loai_phong' => 2, 'id_dich_vu' => 12],

                ['id_loai_phong' => 3, 'id_dich_vu' => 1],
                ['id_loai_phong' => 3, 'id_dich_vu' => 3],
                ['id_loai_phong' => 3, 'id_dich_vu' => 5],
                ['id_loai_phong' => 3, 'id_dich_vu' => 6],
                ['id_loai_phong' => 3, 'id_dich_vu' => 7],
                ['id_loai_phong' => 3, 'id_dich_vu' => 8],
                ['id_loai_phong' => 3, 'id_dich_vu' => 13],

                ['id_loai_phong' => 4, 'id_dich_vu' => 1],
                ['id_loai_phong' => 4, 'id_dich_vu' => 2],
                ['id_loai_phong' => 4, 'id_dich_vu' => 3],
                ['id_loai_phong' => 4, 'id_dich_vu' => 4],
                ['id_loai_phong' => 4, 'id_dich_vu' => 5],
                ['id_loai_phong' => 4, 'id_dich_vu' => 6],
                ['id_loai_phong' => 4, 'id_dich_vu' => 9],
                ['id_loai_phong' => 4, 'id_dich_vu' => 13],

                ['id_loai_phong' => 5, 'id_dich_vu' => 1],
                ['id_loai_phong' => 5, 'id_dich_vu' => 3],
                ['id_loai_phong' => 5, 'id_dich_vu' => 5],
                ['id_loai_phong' => 5, 'id_dich_vu' => 6],
                ['id_loai_phong' => 5, 'id_dich_vu' => 7],
                ['id_loai_phong' => 5, 'id_dich_vu' => 11],
                ['id_loai_phong' => 5, 'id_dich_vu' => 14],
                ['id_loai_phong' => 5, 'id_dich_vu' => 15],

                ['id_loai_phong' => 6, 'id_dich_vu' => 1],
                ['id_loai_phong' => 6, 'id_dich_vu' => 3],
                ['id_loai_phong' => 6, 'id_dich_vu' => 5],
                ['id_loai_phong' => 6, 'id_dich_vu' => 8],
                ['id_loai_phong' => 6, 'id_dich_vu' => 10],
                ['id_loai_phong' => 6, 'id_dich_vu' => 15],
                ['id_loai_phong' => 6, 'id_dich_vu' => 16],
                ['id_loai_phong' => 6, 'id_dich_vu' => 17],

                ['id_loai_phong' => 7, 'id_dich_vu' => 1],
                ['id_loai_phong' => 7, 'id_dich_vu' => 2],
                ['id_loai_phong' => 7, 'id_dich_vu' => 3],
                ['id_loai_phong' => 7, 'id_dich_vu' => 5],
                ['id_loai_phong' => 7, 'id_dich_vu' => 6],
                ['id_loai_phong' => 7, 'id_dich_vu' => 14],
                ['id_loai_phong' => 7, 'id_dich_vu' => 18],
                ['id_loai_phong' => 7, 'id_dich_vu' => 19],
                ['id_loai_phong' => 7, 'id_dich_vu' => 20],
            ]
        );
    }
}
