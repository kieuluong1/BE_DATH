<?php
/**
 * =============================================================
 * DanhGiaController - Controller quản lý đánh giá
 * =============================================================
 * API này dùng để: Lấy đánh giá theo phòng, tạo đánh giá, xem lịch sử đánh giá
 * Ai gọi: User (mobile app), Admin (web quản lý)
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\DanhGia;
use App\Models\LichSuDanhGia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DanhGiaController extends Controller
{
    // =============================================================
    // USER: Lấy danh sách đánh giá theo phòng
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/danh-gia/phong/{id} - Đánh giá theo phòng
     * =================================================================
     * Mô tả: Lấy danh sách đánh giá của một phòng,
     *         kèm thông tin người đánh giá, điểm TB
     * Input: ID phòng (URL param)
     * Output:
     *   - data: Danh sách đánh giá (sao, nội dung, ngày, người đánh giá)
     *   - tong_review: Tổng số lượt đánh giá
     *   - diem_trung_binh: Điểm đánh giá trung bình
     * Ai gọi: User (mobile app) - xem đánh giá trong DetailPhong
     * =================================================================
     */
    public function getDanhGiaTheoPhong($id_phong)
    {
        // Query lấy đánh giá + join thông tin người dùng
        $reviews = DanhGia::where('danh_gias.id_phong', $id_phong)
            ->join('nguoi_dungs', 'danh_gias.id_nguoi_dung', 'nguoi_dungs.id')
            ->select(
                'danh_gias.id',
                'danh_gias.id_phong',
                'danh_gias.id_nguoi_dung',
                'danh_gias.so_sao',              // Số sao đánh giá (1-5)
                'danh_gias.noi_dung',            // Nội dung đánh giá
                'danh_gias.created_at',          // Thời gian đánh giá
                'nguoi_dungs.ho_ten',            // Tên người đánh giá
                'nguoi_dungs.anh_dai_dien'       // Avatar người đánh giá
            )
            ->orderBy('danh_gias.id', 'desc')   // Mới nhất trước
            ->get();

        // Đếm tổng số review
        $tong = $reviews->count();
        
        // Tính điểm trung bình (làm tròn 1 chữ số)
        $diem_tb = $tong > 0 ? round($reviews->avg('so_sao'), 1) : 0;

        // Format ngày đánh giá sang DD/MM/YYYY
        foreach ($reviews as $item) {
            $item->ngay_danh_gia = Carbon::parse($item->created_at)->format('d/m/Y');
        }

        return response()->json([
            'data' => $reviews,
            'tong_review' => $tong,
            'diem_trung_binh' => $diem_tb,
        ]);
    }

    // =============================================================
    // USER: Tạo đánh giá mới
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/danh-gia - Tạo đánh giá
     * =================================================================
     * Mô tả: User tạo đánh giá cho phòng đã ở
     * Input:
     *   - id_phong: ID phòng cần đánh giá
     *   - so_sao: Số sao (1-5)
     *   - noi_dung: Nội dung đánh giá (optional)
     * Output: Thông tin đánh giá đã tạo
     * Ai gọi: User (mobile app) - sau khi checkout, bấm "Đánh giá"
     * =================================================================
     */
    public function taoDanhGia(Request $request)
    {
        // Lấy user hiện tại
        $user = Auth::guard('sanctum')->user();
        
        // Chưa đăng nhập → báo lỗi
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập để đánh giá.',
            ], 401);
        }

        // Validate dữ liệu
        $request->validate([
            'id_phong' => 'required|integer|exists:phongs,id',
            'so_sao' => 'required|integer|min:1|max:5',  // 1-5 sao
            'noi_dung' => 'nullable|string|max:1000',
        ]);

        // Tạo đánh giá mới
        $review = DanhGia::create([
            'id_phong' => $request->id_phong,
            'id_nguoi_dung' => $user->id,
            'so_sao' => $request->so_sao,
            'noi_dung' => $request->noi_dung,
        ]);

        // Lưu lịch sử đánh giá (để track thay đổi)
        LichSuDanhGia::create([
            'id_danh_gia' => $review->id,
            'id_nguoi_dung' => $user->id,
            'hanh_dong' => 'tao_moi',
            'noi_dung_moi' => $request->noi_dung,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đánh giá thành công.',
            'data' => $review,
        ]);
    }

    // =============================================================
    // USER: Lấy lịch sử đánh giá của mình
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/danh-gia/lich-su - Lịch sử đánh giá
     * =================================================================
     * Mô tả: Lấy danh sách đánh giá mà user đã tạo
     * Input: Không có (lấy từ auth user)
     * Output: Danh sách đánh giá (kèm thông tin phòng)
     * Ai gọi: User (mobile app) - màn hình "Lịch sử đánh giá"
     * =================================================================
     */
    public function lichSuDanhGia()
    {
        // Lấy user hiện tại
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng đăng nhập.',
            ], 401);
        }

        // Query lấy đánh giá của user + join thông tin phòng
        $list = DanhGia::where('danh_gias.id_nguoi_dung', $user->id)
            ->join('phongs', 'danh_gias.id_phong', 'phongs.id')
            ->select(
                'danh_gias.id',
                'danh_gias.so_sao',
                'danh_gias.noi_dung',
                'danh_gias.created_at as ngay_danh_gia',  // Đổi tên cho dễ hiểu
                'phongs.ten_phong',                       // Tên phòng
                'phongs.hinh_anh'                         // Hình phòng
            )
            ->orderBy('danh_gias.id', 'desc')
            ->get();

        return response()->json([
            'data' => $list,
        ]);
    }
}
