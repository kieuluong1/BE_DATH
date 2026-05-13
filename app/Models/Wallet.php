<?php
/**
 * =============================================================
 * Model: Wallet - Mô hình Ví tiền
 * =============================================================
 * Bảng: wallets
 * Mô tả: Lưu số dư ví tiền của người dùng
 * Các trường chính:
 *   - user_id: ID người dùng (FK → nguoi_dungs)
 *   - balance: Số dư ví (VNĐ)
 * Flow hoạt động:
 *   - Nạp tiền → balance tăng
 *   - Thanh toán → balance giảm
 *   - Hoàn tiền → balance tăng
 * =============================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    // Tên bảng trong database
    protected $table = 'wallets';

    // Các trường có thể được gán hàng loạt
    protected $fillable = [
        'user_id',  // FK → bảng nguoi_dungs
        'balance',  // Số dư ví (decimal)
    ];

    // Ép kiểu số dư thành decimal 2 chữ số
    protected $casts = [
        'balance' => 'decimal:2',
    ];

    // =============================================================
    // QUAN HỆ: Lấy thông tin user sở hữu ví
    // =============================================================
    
    /**
     * User sở hữu ví này
     * Kiểu: belongsTo (NguoiDung)
     * Mô tả: Mỗi ví thuộc về 1 người dùng
     * Sử dụng: $wallet->user->ho_ten
     */
    public function user()
    {
        return $this->belongsTo(NguoiDung::class, 'user_id');
    }

    // =============================================================
    // QUAN HỆ: Lấy lịch sử giao dịch của ví
    // =============================================================
    
    /**
     * Danh sách giao dịch của ví
     * Kiểu: hasMany (Transaction)
     * Mô tả: Mỗi ví có nhiều giao dịch (nạp, thanh toán, hoàn)
     * Sử dụng: $wallet->transactions
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    // =============================================================
    // HÀM TIỆN ÍCH: Tạo hoặc lấy ví của user
    // =============================================================
    
    /**
     * Tạo ví mới hoặc lấy ví hiện có của user
     * Mô tả: Nếu user chưa có ví → tạo ví mới với balance = 0
     *         Nếu đã có → trả về ví hiện tại
     * Input: $userId - ID người dùng
     * Output: Object Wallet
     * Sử dụng: Wallet::firstOrCreateForUser($userId)
     */
    public static function firstOrCreateForUser($userId)
    {
        return self::firstOrCreate(
            ['user_id' => $userId],  // Điều kiện tìm kiếm
            ['balance' => 0]          // Giá trị mặc định nếu tạo mới
        );
    }
}
