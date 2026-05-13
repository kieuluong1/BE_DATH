<?php
/**
 * =============================================================
 * Model: DatPhong - Mô hình đặt phòng
 * =============================================================
 * Bảng: dat_phongs
 * Mô tả: Lưu thông tin đơn đặt phòng của khách hàng
 *
 * =============================================================
 * TRẠNG THÁI THANH TOÁN (trang_thai):
 * =============================================================
 * 1. pending_payment   - Chờ thanh toán / Đặt cọc
 *    • User chưa thanh toán hoặc chưa đặt cọc
 *    • Trạng thái ban đầu khi tạo đơn
 *
 * 2. deposit_paid     - Đã đặt cọc (30%)
 *    • User đã đặt cọc thành công (tiền mặt)
 *    • Admin xác nhận đã nhận tiền đặt cọc
 *
 * 3. fully_paid       - Thanh toán đầy đủ (100%)
 *    • User đã thanh toán 100% qua QR/Online
 *    • Hoặc admin xác nhận thanh toán đủ tiền mặt
 *
 * 4. confirmed        - Đơn đã xác nhận, đã nhận phòng
 *
 * 5. completed        - Hoàn thành (đã trả phòng)
 *
 * 6. cancelled        - Đã hủy
 *
 * =============================================================
 * CÁC TRƯỜNG LIÊN QUAN:
 * =============================================================
 * - trang_thai: String - Trạng thái thanh toán (xem ở trên)
 * - thanh_tien: Float - Tổng tiền phòng
 * - so_tien_da_thanh_toan: Float - Số tiền đã thanh toán
 * - phuong_thuc_thanh_toan: String - qr/cash/wallet
 * =============================================================
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatPhong extends Model
{
    // Tên bảng trong database
    protected $table = 'dat_phongs';

    // Các trường có thể được gán giá trị hàng loạt (mass assignment)
    protected $fillable = [
        'ma_dat_phong',           // Mã đặt phòng (unique)
        'id_khach_hang',          // FK → bảng nguoi_dungs
        'so_nguoi_lon',           // Số người lớn
        'so_tre_em',              // Số trẻ em
        'thanh_tien',             // Tổng tiền
        'trang_thai',             // Trạng thái thanh toán
        'da_huy',                 // Đã hủy (0/1)
        'so_tien_da_thanh_toan',  // Số tiền đã thanh toán
        'phuong_thuc_thanh_toan', // Phương thức: qr, cash, wallet
    ];

    // Ép kiểu dữ liệu khi đọc từ DB
    protected $casts = [
        'thanh_tien' => 'float',
        'so_tien_da_thanh_toan' => 'float',
        'da_huy' => 'integer',
    ];

    // =============================================================
    // CONSTANTS: Các trạng thái thanh toán
    // =============================================================
    const STATUS_PENDING_PAYMENT = 'pending_payment';   // Chờ thanh toán
    const STATUS_DEPOSIT_PAID = 'deposit_paid';         // Đã đặt cọc (30%)
    const STATUS_FULLY_PAID = 'fully_paid';            // Thanh toán đầy đủ (100%)
    const STATUS_CONFIRMED = 'confirmed';               // Đã xác nhận
    const STATUS_COMPLETED = 'completed';               // Hoàn thành
    const STATUS_CANCELLED = 'cancelled';               // Đã hủy

    // =============================================================
    // QUAN HỆ: Lấy thông tin khách hàng
    // =============================================================
    public function khachHang()
    {
        return $this->belongsTo(\App\Models\NguoiDung::class, 'id_khach_hang');
    }

    // =============================================================
    // QUAN HỆ: Lấy chi tiết các phòng đã đặt
    // =============================================================
    public function chiTietDatPhong()
    {
        return $this->hasMany(\App\Models\ChiTietDatPhong::class, 'id_dat_phong');
    }

    // =============================================================
    // HELPER: Kiểm tra đã thanh toán đầy đủ chưa
    // =============================================================
    public function isFullyPaid(): bool
    {
        return $this->trang_thai === self::STATUS_FULLY_PAID;
    }

    // =============================================================
    // HELPER: Kiểm tra đã đặt cọc chưa
    // =============================================================
    public function isDepositPaid(): bool
    {
        return $this->trang_thai === self::STATUS_DEPOSIT_PAID;
    }

    // =============================================================
    // HELPER: Kiểm tra đã hủy chưa
    // =============================================================
    public function isCancelled(): bool
    {
        return $this->trang_thai === self::STATUS_CANCELLED || $this->da_huy === 1;
    }

    // =============================================================
    // HELPER: Lấy text trạng thái thanh toán
    // =============================================================
    public function getPaymentStatusText(): string
    {
        return match($this->trang_thai) {
            self::STATUS_PENDING_PAYMENT => 'Chờ thanh toán',
            self::STATUS_DEPOSIT_PAID => 'Đã đặt cọc',
            self::STATUS_FULLY_PAID => 'Đã thanh toán',
            self::STATUS_CONFIRMED => 'Đã xác nhận',
            self::STATUS_COMPLETED => 'Hoàn thành',
            self::STATUS_CANCELLED => 'Đã hủy',
            default => 'Không xác định'
        };
    }
}
