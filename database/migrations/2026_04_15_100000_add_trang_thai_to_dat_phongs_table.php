<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dat_phongs', function (Blueprint $table) {
            if (!Schema::hasColumn('dat_phongs', 'trang_thai')) {
                $table->string('trang_thai')->default('cho_xac_nhan')->after('thanh_toan');
            }
            if (!Schema::hasColumn('dat_phongs', 'da_huy')) {
                $table->integer('da_huy')->default(0)->after('trang_thai');
            }
            if (!Schema::hasColumn('dat_phongs', 'da_dat_coc')) {
                $table->integer('da_dat_coc')->default(0)->after('da_huy');
            }
            if (!Schema::hasColumn('dat_phongs', 'so_tien_da_thanh_toan')) {
                $table->double('so_tien_da_thanh_toan')->default(0)->after('da_dat_coc');
            }
            if (!Schema::hasColumn('dat_phongs', 'phuong_thuc_thanh_toan')) {
                $table->string('phuong_thuc_thanh_toan')->nullable()->after('so_tien_da_thanh_toan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dat_phongs', function (Blueprint $table) {
            $columns = ['trang_thai', 'da_huy', 'da_dat_coc', 'so_tien_da_thanh_toan', 'phuong_thuc_thanh_toan'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('dat_phongs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
