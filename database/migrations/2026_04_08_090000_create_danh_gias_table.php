<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('danh_gias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_phong');
            $table->unsignedBigInteger('id_nguoi_dung');
            $table->unsignedTinyInteger('so_sao')->default(5);
            $table->text('noi_dung')->nullable();
            $table->timestamps();

            $table->foreign('id_phong')->references('id')->on('phongs')->onDelete('cascade');
            $table->foreign('id_nguoi_dung')->references('id')->on('nguoi_dungs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('danh_gias');
    }
};

