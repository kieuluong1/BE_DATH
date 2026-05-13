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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('bank_name', 100)->comment('Tên ngân hàng: TPBank, VCB, BIDV...');
            $table->string('account_number', 50)->comment('Số tài khoản');
            $table->string('account_holder', 100)->comment('Tên chủ tài khoản');
            $table->string('branch', 200)->nullable()->comment('Chi nhánh ngân hàng');
            $table->boolean('is_default')->default(false)->comment('Đặt làm tài khoản mặc định');
            $table->timestamps();
            
            // Index để tìm kiếm nhanh
            $table->index(['user_id', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
