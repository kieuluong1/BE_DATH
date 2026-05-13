<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lich_su_danh_gias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_danh_gia');
            $table->unsignedBigInteger('id_nguoi_dung');
            $table->string('hanh_dong', 50)->default('tao_moi');
            $table->text('noi_dung_cu')->nullable();
            $table->text('noi_dung_moi')->nullable();
            $table->timestamps();

            $table->foreign('id_danh_gia')->references('id')->on('danh_gias')->onDelete('cascade');
            $table->foreign('id_nguoi_dung')->references('id')->on('nguoi_dungs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_danh_gias');
    }
};

