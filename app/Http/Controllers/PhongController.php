<?php
/**
 * =============================================================
 * PhongController - Controller quản lý phòng (chi tiết)
 * =============================================================
 * API này dùng để: Lấy chi tiết phòng, kiểm tra phòng trống
 * Ai gọi: User (mobile app) - xem chi tiết phòng
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\ChiTietDichVu;
use App\Models\ChiTietDatPhong;
use App\Models\DanhGia;
use App\Models\Phong;
use App\Models\YeuThich;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhongController extends Controller
{
    // =============================================================
    // USER: Lấy chi tiết phòng
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/phongs/{id}/detail - Chi tiết phòng
     * =================================================================
     * Mô tả: Lấy thông tin chi tiết phòng, dịch vụ kèm theo,
     *         điểm đánh giá, trạng thái yêu thích
     * Input: ID phòng (URL param)
     * Output:
     *   - data: Thông tin phòng (tên, giá, hình ảnh, mô tả...)
     *   - list_dich_vu: Danh sách dịch vụ của loại phòng
     * Ai gọi: User (mobile app) - màn hình DetailPhong
     * =================================================================
     */
    public function getDataDetailPhong($id)
    {
        // Lấy user hiện tại (có thể null nếu chưa đăng nhập)
        $user = Auth::guard('sanctum')->user();

        // Kiểm tra user đã yêu thích phòng này chưa
        $yeu_thich = null;
        if ($user) {
            $yeu_thich = YeuThich::where('id_nguoi_dung', $user->id)
                ->where('id_phong', $id)
                ->first();
        }

        // Query lấy thông tin phòng + join loại phòng để lấy thêm thông tin
        $phong = Phong::where('phongs.id', $id)
                        ->join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
                        ->select(
                            'phongs.*',                           // Tất cả fields của phòng
                            'loai_phongs.ten_loai_phong',         // Tên loại phòng
                            'loai_phongs.so_nguoi_lon',           // Số người lớn tối đa
                            'loai_phongs.so_tre_em'               // Số trẻ em tối đa
                        )
                        ->first();

        // Lấy danh sách dịch vụ của loại phòng này
        $list_dich_vu = ChiTietDichVu::where('id_loai_phong', $phong->loai_phong_id)
                                        ->join('dich_vus', 'chi_tiet_dich_vus.id_dich_vu', 'dich_vus.id')
                                        ->select('dich_vus.*')
                                        ->get();

        // Đếm số lượt đánh giá
        $tong_review = DanhGia::where('id_phong', $id)->count();
        
        // Tính điểm đánh giá trung bình
        $diem_trung_binh = DanhGia::where('id_phong', $id)->avg('so_sao');

        // Gán thêm thông tin vào object phòng
        $phong->yeu_thich = $yeu_thich ? true : false;              // Có yêu thích không
        $phong->tong_review = $tong_review;                         // Tổng số review
        $phong->diem_trung_binh = $diem_trung_binh ? round($diem_trung_binh, 1) : 0; // Điểm TB (làm tròn 1 chữ số)

        return response()->json([
            'data'          => $phong,
            'list_dich_vu'  => $list_dich_vu,
        ]);
    }

    // =============================================================
    // USER: Kiểm tra phòng còn trống không
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/phongs/{id}/check - Kiểm tra phòng trống
     * =================================================================
     * Mô tả: Kiểm tra xem phòng có đang bị đặt trong ngày hôm nay không
     * Input: ID phòng (URL param)
     * Output:
     *   - status: Thành công hay thất bại
     *   - is_booked: true = đã đặt, false = còn trống
     *   - message: Thông báo chi tiết
     * Ai gọi: User (mobile app) - trước khi đặt phòng
     * =================================================================
     */
    public function checkPhongDaDat($id)
    {
        // Tìm phòng theo ID
        $phong = Phong::find($id);
        
        // Phòng không tồn tại → báo lỗi
        if (!$phong) {
            return response()->json([
                'status' => false,
                'is_booked' => true,
                'message' => 'Phòng không tồn tại.',
            ], 404);
        }

        // Kiểm tra tình trạng phòng (0 = hết, 1 = còn)
        if ((int) $phong->tinh_trang !== 1) {
            return response()->json([
                'status' => true,
                'is_booked' => true,
                'message' => 'Phòng này đã được đặt.',
            ]);
        }

        // Lấy ngày hôm nay
        $today = Carbon::now()->format('Y-m-d');
        
        // Kiểm tra xem có booking nào đang check-in hôm nay không
        $dang_co_khach = ChiTietDatPhong::where('id_phong', $id)
            ->whereDate('ngay_den', '<=', $today)    // Ngày check-in <= hôm nay
            ->whereDate('ngay_di', '>=', $today)     // Ngày check-out >= hôm nay
            ->exists();                              // Trả về true/false

        return response()->json([
            'status' => true,
            'is_booked' => $dang_co_khach,
            'message' => $dang_co_khach ? 'Phòng này đã được đặt.' : 'Phòng còn trống.',
        ]);
    }
}
