<?php
/**
 * =============================================================
 * Model: Notification - Mô hình Thông báo
 * =============================================================
 * Bảng: notifications
 * Mô tả: Lưu thông báo gửi đến người dùng
 * Các trường chính:
 *   - user_id: ID người nhận (FK → nguoi_dungs)
 *   - title: Tiêu đề thông báo
 *   - body: Nội dung thông báo
 *   - type: Loại (booking/payment/system/friend)
 *   - data: Dữ liệu kèm theo (JSON)
 *   - is_read: Đã đọc chưa (boolean)
 * Flow:
 *   1. Admin xác nhận/hủy booking → tạo notification
 *   2. Lưu vào DB + gửi FCM notification
 *   3. User mở app → thấy thông báo
 * =============================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Tên bảng trong database
    protected $table = 'notifications';

    // Các trường có thể được gán hàng loạt
    protected $fillable = [
        'user_id',  // FK → bảng nguoi_dungs
        'title',    // Tiêu đề
        'body',     // Nội dung
        'type',     // Loại thông báo
        'data',     // Dữ liệu kèm theo (JSON array)
        'is_read',  // Đã đọc chưa
    ];

    // Ép kiểu dữ liệu
    protected $casts = [
        'data' => 'array',     // JSON → array khi đọc
        'is_read' => 'boolean', // 0/1 → true/false
    ];

    // =============================================================
    // QUAN HỆ: Lấy thông tin user nhận thông báo
    // =============================================================
    
    /**
     * User nhận thông báo
     * Kiểu: belongsTo (NguoiDung)
     * Mô tả: Mỗi thông báo gửi đến 1 người dùng
     * Sử dụng: $notification->user->ho_ten
     */
    public function user()
    {
        return $this->belongsTo(NguoiDung::class, 'user_id');
    }

    // =============================================================
    // HẰNG SỐ: Loại thông báo (TYPE)
    // =============================================================
    
    /**
     * Các loại thông báo:
     * - TYPE_BOOKING: Liên quan đến đặt phòng (xác nhận, hủy)
     * - TYPE_PAYMENT: Liên quan đến thanh toán (nạp, hoàn)
     * - TYPE_SYSTEM: Thông báo hệ thống
     * - TYPE_FRIEND: Liên quan đến bạn bè
     */
    const TYPE_BOOKING = 'booking';   // Đặt phòng
    const TYPE_PAYMENT = 'payment';   // Thanh toán
    const TYPE_SYSTEM = 'system';     // Hệ thống
    const TYPE_FRIEND = 'friend';      // Bạn bè

    // =============================================================
    // HÀM TIỆN ÍCH: Đếm thông báo chưa đọc
    // =============================================================
    
    /**
     * Đếm số thông báo chưa đọc của user
     * Mô tả: Query đếm các notification có is_read = false
     * Input: $userId - ID người dùng
     * Output: Số lượng thông báo chưa đọc (integer)
     * Sử dụng: Notification::unreadCount($userId)
     */
    public static function unreadCount($userId)
    {
        return self::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    // =============================================================
    // HÀM TIỆN ÍCH: Đánh dấu tất cả đã đọc
    // =============================================================
    
    /**
     * Đánh dấu tất cả thông báo của user là đã đọc
     * Mô tả: Cập nhật is_read = true cho tất cả notification
     * Input: $userId - ID người dùng
     * Output: Số bản ghi đã cập nhật
     * Sử dụng: Notification::markAllAsRead($userId)
     */
    public static function markAllAsRead($userId)
    {
        return self::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
