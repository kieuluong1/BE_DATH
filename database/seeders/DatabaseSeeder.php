<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->call([
            NguoiDungSeeder::class,
            LoaiPhongSeeder::class,
            DichVuSeeder::class,
            PhongSeeder::class,
            ChiTietDichVuSeeder::class,
            BaiVietSeeder::class,
            DatPhongSeeder::class,
            ChiTietDatPhongSeeder::class,
            DanhGiaSeeder::class,
            LichSuDatPhongSeeder::class,
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
