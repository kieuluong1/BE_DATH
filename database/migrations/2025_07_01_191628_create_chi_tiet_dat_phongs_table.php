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
        Schema::create('chi_tiet_dat_phongs', function (Blueprint $table) {
            $table->id();
            $table->integer('id_phong');
            $table->integer('id_dat_phong');
            $table->integer('id_nguoi_dung'); // Optional: ID of the user who made the booking
            $table->date('ngay_den');
            $table->date('ngay_di');
            $table->double('gia_phong')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_dat_phongs');
    }
};
