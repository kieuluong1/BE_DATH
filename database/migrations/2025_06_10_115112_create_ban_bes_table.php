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
        Schema::create('ban_bes', function (Blueprint $table) {
            $table->id();
            $table->integer('nguoi_dung_1');
            $table->integer('nguoi_dung_2');
            $table->integer('is_chap_nhan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ban_bes');
    }
};
