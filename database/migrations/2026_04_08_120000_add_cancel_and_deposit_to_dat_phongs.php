<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dat_phongs', function (Blueprint $table) {
            $table->boolean('da_huy')->default(false)->after('thanh_toan');
            $table->boolean('da_dat_coc')->default(false)->after('da_huy');
            $table->double('so_tien_da_thanh_toan')->default(0)->after('da_dat_coc');
            $table->string('phuong_thuc_thanh_toan', 50)->nullable()->after('so_tien_da_thanh_toan');
        });
    }

    public function down(): void
    {
        Schema::table('dat_phongs', function (Blueprint $table) {
            $table->dropColumn(['da_huy', 'da_dat_coc', 'so_tien_da_thanh_toan', 'phuong_thuc_thanh_toan']);
        });
    }
};

