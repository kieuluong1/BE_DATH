<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lich_su_dat_phongs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_dat_phong');
            $table->unsignedBigInteger('id_nguoi_dung');
            $table->string('trang_thai', 50)->default('da_tao_don');
            $table->string('ghi_chu')->nullable();
            $table->timestamps();

            $table->foreign('id_dat_phong')->references('id')->on('dat_phongs')->onDelete('cascade');
            $table->foreign('id_nguoi_dung')->references('id')->on('nguoi_dungs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_dat_phongs');
    }
};

