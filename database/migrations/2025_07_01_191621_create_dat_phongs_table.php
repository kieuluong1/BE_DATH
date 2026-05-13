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
        Schema::create('dat_phongs', function (Blueprint $table) {
            $table->id();
            $table->string('ma_dat_phong')->unique()->nullable();
            $table->integer('id_khach_hang');
            $table->integer('so_nguoi_lon')->default(1);
            $table->integer('so_tre_em')->default(0);
            $table->double('thanh_tien')->default(0);
            $table->integer('thanh_toan')->default(0); // 0: chưa thanh toán, 1: đã thanh toán
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_phongs');
    }
};
