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
        Schema::create('phongs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_phong');
            $table->integer('loai_phong_id');
            $table->integer('tinh_trang')->default(1);
            $table->double('dien_tich')->default(30);
            $table->longText('dich_vu')->nullable();
            $table->integer('vi_tri')->nullable()->comment('Vị trí tầng, ví dụ: 1, 2, 3...');
            $table->string('hinh_anh')->nullable();
            $table->longText('mo_ta')->nullable();
            $table->double('gia_phong');
            $table->double('gia_khuyen_mai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phongs');
    }
};
