<?php
/**
 * =============================================================
 * Model: Transaction - Mô hình Giao dịch
 * =============================================================
 * Bảng: transactions
 * Mô tả: Lưu lịch sử giao dịch của ví tiền
 * Các trường chính:
 *   - user_id: ID người dùng (FK → nguoi_dungs)
 *   - amount: Số tiền giao dịch (VNĐ)
 *   - type: Loại giao dịch (deposit/payment/refund/bonus)
 *   - description: Mô tả giao dịch
 *   - reference_id: ID tham chiếu (VD: booking_id)
 *   - status: Trạng thái (pending/completed/failed)
 * =============================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Tên bảng trong database
    protected $table = 'transactions';

    // Các trường có thể được gán hàng loạt
    protected $fillable = [
        'user_id',       // FK → bảng nguoi_dungs
        'amount',        // Số tiền giao dịch
        'type',          // Loại giao dịch
        'description',   // Mô tả
        'reference_id',  // ID tham chiếu (VD: booking_id)
        'status',        // Trạng thái giao dịch
    ];

    // Ép kiểu số tiền thành decimal 2 chữ số
    protected $casts = [
        'amount' => 'decimal:2',
    ];

    // =============================================================
    // QUAN HỆ: Lấy thông tin user thực hiện giao dịch
    // =============================================================
    
    /**
     * User thực hiện giao dịch
     * Kiểu: belongsTo (NguoiDung)
     * Mô tả: Mỗi giao dịch thuộc về 1 người dùng
     * Sử dụng: $transaction->user->ho_ten
     */
    public function user()
    {
        return $this->belongsTo(NguoiDung::class, 'user_id');
    }

    // =============================================================
    // QUAN HỆ: Lấy thông tin booking liên quan (nếu có)
    // =============================================================
    
    /**
     * Booking liên quan đến giao dịch
     * Kiểu: belongsTo (DatPhong)
     * Mô tả: Giao dịch có thể liên quan đến 1 đặt phòng
     * Sử dụng: $transaction->booking->ma_dat_phong
     */
    public function booking()
    {
        return $this->belongsTo(DatPhong::class, 'reference_id');
    }

    // =============================================================
    // HẰNG SỐ: Loại giao dịch (TYPE)
    // =============================================================
    
    /**
     * Các loại giao dịch:
     * - TYPE_DEPOSIT: Nạp tiền vào ví
     * - TYPE_PAYMENT: Thanh toán bằng ví
     * - TYPE_REFUND: Hoàn tiền
     * - TYPE_BONUS: Tiền thưởng (khuyến mãi)
     */
    const TYPE_DEPOSIT = 'deposit';   // Nạp tiền
    const TYPE_PAYMENT = 'payment';   // Thanh toán
    const TYPE_REFUND = 'refund';     // Hoàn tiền
    const TYPE_BONUS = 'bonus';       // Thưởng

    // =============================================================
    // HẰNG SỐ: Trạng thái giao dịch (STATUS)
    // =============================================================
    
    /**
     * Các trạng thái giao dịch:
     * - STATUS_PENDING: Đang chờ xử lý
     * - STATUS_COMPLETED: Đã hoàn thành
     * - STATUS_FAILED: Thất bại
     */
    const STATUS_PENDING = 'pending';     // Đang chờ
    const STATUS_COMPLETED = 'completed'; // Hoàn thành
    const STATUS_FAILED = 'failed';      // Thất bại
}
