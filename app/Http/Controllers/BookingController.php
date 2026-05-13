<?php
/**
 * =============================================================
 * BookingController - Controller quản lý đặt phòng
 * =============================================================
 * API này dùng để: Tạo đơn đặt phòng, thanh toán, hủy đặt phòng, xem lịch sử
 * Ai gọi: User (mobile app), Admin (web)
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\ChiTietDatPhong;
use App\Models\DatPhong;
use App\Models\LichSuDatPhong;
use App\Models\LoaiPhong;
use App\Models\Phong;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\FCMService;
use App\Models\Notification;

class BookingController extends Controller
{
    // =============================================================
    // Khởi tạo FCM Service để gửi thông báo push notification
    // =============================================================
    protected $fcmService;

    public function __construct()
    {
        $this->fcmService = new FCMService();
    }

    /**
     * =================================================================
     * Hàm nội bộ: Gửi thông báo booking cho user
     * =================================================================
     * Mô tả: Lưu thông báo vào database + gửi FCM notification
     * Input:
     *   - $userId: ID người dùng
     *   - $bookingId: ID đặt phòng
     *   - $status: Trạng thái (da_tao_don, da_dat_coc, da_huy...)
     *   - $title: Tiêu đề thông báo
     *   - $body: Nội dung thông báo
     *   - $data: Dữ liệu kèm theo (optional)
     * Output: Trả về notification đã tạo hoặc false
     * =================================================================
     */
    private function sendBookingNotification($userId, $bookingId, $status, $title, $body, $data = [])
    {
        // Tìm user theo ID
        $user = \App\Models\NguoiDung::find($userId);
        
        // Nếu không tìm thấy user → bỏ qua
        if (!$user) {
            return false;
        }

        // Lưu thông báo vào database (bảng notifications)
        $notification = Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => 'booking',
            'data' => array_merge($data, ['booking_id' => $bookingId, 'status' => $status]),
            'is_read' => false, // Mặc định chưa đọc
        ]);

        // Gửi FCM notification nếu user có FCM token
        if ($user->fcm_token) {
            $this->fcmService->sendToToken(
                $user->fcm_token,
                $title,
                $body,
                array_merge($data, ['booking_id' => $bookingId, 'status' => $status, 'notification_id' => $notification->id])
            );
        }

        return $notification;
    }

    // =============================================================
    // USER: Kiểm tra và lấy danh sách phòng trống
    // =============================================================
    
    /**
     * =================================================================
     * API: bookingAction - Kiểm tra phòng trống theo số người
     * =================================================================
     * Mô tả: Tính số phòng cần thiết dựa trên số người lớn và trẻ em,
     *         sau đó lấy danh sách phòng trống
     * Input:
     *   - id_loai_phong: ID loại phòng
     *   - so_nguoi_lon: Số người lớn
     *   - so_tre_em: Số trẻ em
     *   - thoi_gian: Ngày check-in (để format)
     * Output: Danh sách phòng trống hoặc thông báo lỗi
     * Ai gọi: User (mobile app) - khi chọn phòng
     * =================================================================
     */
    public function bookingAction(Request $request)
    {
        $data = $request->all();

        // Format ngày từ dạng DD/MM/YYYY sang Y-m-d
        $data['ngay_den'] = Carbon::parse($request->thoi_gian)->format('Y-m-d');
        $data['ngay_di']  = Carbon::parse($request->thoi_gian)->format('Y-m-d');

        // Tìm loại phòng để biết số người tối đa mỗi phòng
        $loai_phong = LoaiPhong::find($request->id_loai_phong);
        
        // Tính số phòng cần thiết cho người lớn
        $so_phong_nguoi_lon = 1;
        $so_phong_tre_em    = 0;
        
        // Nếu số người lớn > sức chứa loại phòng → cần thêm phòng
        if($loai_phong->so_nguoi_lon < $request->so_nguoi_lon) {
            $so_phong_nguoi_lon = ceil($request->so_nguoi_lon / $loai_phong->so_nguoi_lon);
        }

        // Kiểm tra số trẻ em
        if($loai_phong->so_tre_em < $request->so_tre_em) {
            // Nếu loại phòng không có giường trẻ em → báo lỗi
            if($loai_phong->so_tre_em < 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Loại phòng này không có trẻ em'
                ]);
            }
            // Tính số phòng cần cho trẻ em
            $so_phong_tre_em = ceil($request->so_tre_em / $loai_phong->so_tre_em);
        }

        // Lấy số phòng tối đa (vì phòng người lớn và trẻ em có thể khác nhau)
        $so_phong = max($so_phong_nguoi_lon, $so_phong_tre_em);

        // Query lấy danh sách phòng trống (tình trạng = 1 là còn trống)
        $list_phong = Phong::where('loai_phong_id', $request->id_loai_phong)
                            ->where('tinh_trang', 1)
                            ->take($so_phong)
                            ->get();

        // Nếu không có phòng nào trống → báo lỗi
        if(count($list_phong) == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Không có phòng nào trống'
            ]);
        }
        
        return response()->json([
            'status' => true,
            'data' => $list_phong
        ]);
    }

    // =============================================================
    // USER: Tạo đơn đặt phòng mới
    // =============================================================
    
    /**
     * =================================================================
     * API: datPhongAction - Tạo đơn đặt phòng
     * =================================================================
     * Mô tả: Tạo đơn đặt phòng mới, tạo chi tiết đặt phòng cho từng phòng,
     *         cập nhật tình trạng phòng thành "đã đặt"
     * Input:
     *   - list_phong: Mảng ID các phòng
     *   - ngay_den: Ngày check-in
     *   - ngay_di: Ngày check-out
     *   - so_nguoi_lon: Số người lớn
     *   - so_tre_em: Số trẻ em
     *   - so_ngay: Số ngày ở
     * Output: Thông tin đơn đặt phòng (ID, mã đặt phòng, tổng tiền)
     * Ai gọi: User (mobile app) - sau khi chọn phòng và bấm "Đặt phòng"
     * =================================================================
     */
    public function datPhongAction(Request $request)
    {
        $list_phong = $request->list_phong;
        
        // Format ngày
        $ngay_den   = Carbon::parse($request->ngay_den)->format('Y-m-d');
        $ngay_di    = Carbon::parse($request->ngay_di)->format('Y-m-d');
        $id_nguoi_dung = Auth::guard('sanctum')->user()->id;

        // Kiểm tra xem các phòng đã bị đặt trong khoảng thời gian này chưa
        // Query này kiểm tra 3 trường hợp chồng lấn:
        // 1. ngay_den nằm trong khoảng đã đặt
        // 2. ngay_di nằm trong khoảng đã đặt
        // 3. khoảng mới bao trùm khoảng đã đặt
        $check_phong = ChiTietDatPhong::whereIn('id_phong', $list_phong)
                                      ->where(function ($query) use ($ngay_den, $ngay_di) {
                                            $query->whereBetween('ngay_den', [$ngay_den, $ngay_di])
                                                    ->orWhereBetween('ngay_di', [$ngay_den, $ngay_di])
                                                    ->orWhere(function ($query_1) use ($ngay_den, $ngay_di) {
                                                        $query_1->where('ngay_den', '<=', $ngay_den)
                                                                ->where('ngay_di', '>=', $ngay_di);
                                                    });
                                      })
                                      ->join('phongs', 'chi_tiet_dat_phongs.id_phong', 'phongs.id')
                                      ->select('chi_tiet_dat_phongs.*', 'phongs.ten_phong')
                                      ->first();
        
        // Nếu phòng đã bị đặt → báo lỗi
        if($check_phong) {
            return response()->json([
                'status' => false,
                'message' => 'Phòng '.  $check_phong->ten_phong . ' đã được đặt trong khoảng thời gian này'
            ]);
        }

        // Lấy thông tin các phòng được chọn (đảm bảo còn trống)
        $list_phong_data = Phong::whereIn('id', $list_phong)
                                        ->where('tinh_trang', 1)
                                        ->get();

        // Tạo đơn đặt phòng mới
        $dat_phong = DatPhong::create([
            'id_khach_hang' => $id_nguoi_dung,
            'so_nguoi_lon' => $request->so_nguoi_lon,
            'so_tre_em' => $request->so_tre_em,
            'thanh_tien' => 0,      // Tạm = 0, sẽ cập nhật sau
            'thanh_toan' => 0        // Chưa thanh toán
        ]);

        // Tạo mã đặt phòng: DZHS + số thứ tự (vd: DZHS0001)
        $ma_dat_phong = 'DZHS' . str_pad($dat_phong->id, 4, '0', STR_PAD_LEFT);
        $dat_phong->ma_dat_phong = $ma_dat_phong;
        $dat_phong->save();

        // Tính tổng tiền và tạo chi tiết đặt phòng cho từng phòng
        $tong_tien = 0;
        $list_phong_ids = [];
        foreach ($list_phong_data as $phong) {
            // Lấy giá khuyến mãi nếu có, không thì lấy giá gốc
            $gia_phong = $phong->gia_khuyen_mai > 0 ? $phong->gia_khuyen_mai : $phong->gia_phong;
            
            // Tạo chi tiết đặt phòng
            ChiTietDatPhong::create([
                'id_phong'      => $phong->id,
                'id_dat_phong'  => $dat_phong->id,
                'ngay_den'      => $ngay_den,
                'ngay_di'       => $ngay_di,
                'gia_phong'     => $request->so_ngay * $gia_phong,
                'id_nguoi_dung' => $id_nguoi_dung
            ]);
            $list_phong_ids[] = $phong->id;
            $tong_tien += $request->so_ngay * $gia_phong;
        }

        // Cập nhật tình trạng phòng thành "Hết phòng" (tinh_trang = 0)
        if (count($list_phong_ids) > 0) {
            Phong::whereIn('id', $list_phong_ids)->update(['tinh_trang' => 0]);
        }

        // Cập nhật tổng tiền vào đơn
        $dat_phong->thanh_tien = $tong_tien;
        $dat_phong->save();

        // Lưu lịch sử đặt phòng
        LichSuDatPhong::create([
            'id_dat_phong' => $dat_phong->id,
            'id_nguoi_dung' => $id_nguoi_dung,
            'trang_thai' => 'da_tao_don',
            'ghi_chu' => 'Tạo đơn đặt phòng thành công',
        ]);

        // Gửi thông báo cho user về đơn đặt phòng mới
        $this->sendBookingNotification(
            $id_nguoi_dung,
            $dat_phong->id,
            'da_tao_don',
            'Đặt phòng thành công',
            "Đơn đặt phòng #{$ma_dat_phong} đã được tạo. Vui lòng thanh toán để xác nhận.",
            ['ma_dat_phong' => $ma_dat_phong, 'tong_tien' => $tong_tien]
        );

        return response()->json([
                'status' => true,
                'message' => 'Đặt phòng thành công',
                'data' => [
                    'id'           => $dat_phong->id,
                    'ma_dat_phong'  => $ma_dat_phong,
                    'thanh_tien'    => $tong_tien,
                ]
            ]);
    }

    // =============================================================
    // USER: Xác nhận thanh toán đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * API: thanhToanDatPhong - User xác nhận thanh toán/đặt cọc
     * =================================================================
     * Mô tả:
     *   - QR/Online: User gửi yêu cầu → status = pending_payment
     *   - Cash: User đặt cọc 30% → status = deposit_paid
     * 
     * Sau đó admin sẽ xác nhận:
     *   - QR → fully_paid
     *   - Cash → deposit_paid (đã đúng), hoặc fully_paid (thanh toán đủ)
     * =================================================================
     */
    public function thanhToanDatPhong(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $request->validate([
            'ma_dat_phong' => 'required|string',
            'phuong_thuc' => 'nullable|string|max:50',
            'tong_tien' => 'nullable|numeric|min:0',
            'tong_dat_phong' => 'nullable|numeric|min:0',
        ]);

        // Tìm đơn đặt phòng
        $dat_phong = DatPhong::where('ma_dat_phong', $request->ma_dat_phong)
                            ->where('id_khach_hang', $user->id)
                            ->first();

        if (!$dat_phong) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy đơn đặt phòng.',
            ], 404);
        }

        // Kiểm tra đã hủy
        if ($dat_phong->trang_thai === DatPhong::STATUS_CANCELLED) {
            return response()->json([
                'status' => false,
                'message' => 'Đơn đã bị hủy.',
            ], 400);
        }

        // Kiểm tra đã thanh toán rồi
        if ($dat_phong->trang_thai === DatPhong::STATUS_FULLY_PAID) {
            return response()->json([
                'status' => true,
                'message' => 'Đơn đã thanh toán đầy đủ.',
            ]);
        }

        $phuong_thuc = $request->phuong_thuc ?: 'unknown';
        $so_tien_da_thanh_toan = $request->filled('tong_tien') ? (double) $request->tong_tien : 0;
        $tong_tien_dat_phong = $request->filled('tong_dat_phong') ? (double) $request->tong_dat_phong : $dat_phong->thanh_tien;

        // Lưu thông tin thanh toán
        $dat_phong->phuong_thuc_thanh_toan = $phuong_thuc;
        $dat_phong->so_tien_da_thanh_toan = $so_tien_da_thanh_toan;

        // Xử lý theo hình thức thanh toán
        $isOnline = in_array($phuong_thuc, ['qr', 'online', 'banking']);
        $isCash = in_array($phuong_thuc, ['cash', 'cod']);

        if ($isCash) {
            // Tiền mặt: đặt cọc 30% thành công
            $dat_phong->trang_thai = DatPhong::STATUS_DEPOSIT_PAID;
        } else {
            // QR/Online: chờ admin xác nhận đã nhận được tiền
            $dat_phong->trang_thai = DatPhong::STATUS_PENDING_PAYMENT;
        }
        $dat_phong->save();

        // Lưu lịch sử
        $trang_thai_lich_su = $isCash ? 'deposit_paid' : 'pending_payment';
        LichSuDatPhong::create([
            'id_dat_phong' => $dat_phong->id,
            'id_nguoi_dung' => $user->id,
            'trang_thai' => $trang_thai_lich_su,
            'ghi_chu' => ($isCash ? 'Đặt cọc tiền mặt ' : 'Đã chuyển khoản, chờ xác nhận ') 
                . number_format($so_tien_da_thanh_toan, 0, ',', '.') . 'đ',
        ]);

        // Gửi thông báo
        $so_tien_con_lai = max($tong_tien_dat_phong - $so_tien_da_thanh_toan, 0);
        $title = $isCash ? 'Đặt cọc thành công' : 'Yêu cầu thanh toán';
        $body = $isCash 
            ? "Bạn đã đặt cọc " . number_format($so_tien_da_thanh_toan, 0, ',', '.') . "đ cho đơn #{$dat_phong->ma_dat_phong}. Số tiền còn lại " . number_format($so_tien_con_lai, 0, ',', '.') . "đ sẽ thanh toán khi nhận phòng."
            : "Yêu cầu thanh toán " . number_format($so_tien_da_thanh_toan, 0, ',', '.') . "đ cho đơn #{$dat_phong->ma_dat_phong} đã được ghi nhận. Vui lòng chờ admin xác nhận.";
        
        $this->sendBookingNotification(
            $user->id,
            $dat_phong->id,
            $trang_thai_lich_su,
            $title,
            $body,
            [
                'ma_dat_phong' => $dat_phong->ma_dat_phong, 
                'trang_thai' => $dat_phong->trang_thai,
                'so_tien_da_thanh_toan' => $so_tien_da_thanh_toan,
                'so_tien_con_lai' => $so_tien_con_lai,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => $isCash ? 'Đặt cọc thành công.' : 'Đã ghi nhận, vui lòng chờ admin xác nhận.',
            'data' => [
                'so_tien_da_thanh_toan' => $so_tien_da_thanh_toan,
                'so_tien_con_lai' => $so_tien_con_lai,
                'trang_thai' => $dat_phong->trang_thai,
            ]
        ]);
    }

    // =============================================================
    // USER: Hủy đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * API: huyDatPhong - Hủy đặt phòng
     * =================================================================
     */
    public function huyDatPhong(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $request->validate([
            'ma_dat_phong' => 'required|string',
        ]);

        $dat_phong = DatPhong::where('ma_dat_phong', $request->ma_dat_phong)
            ->where('id_khach_hang', $user->id)
            ->first();

        if (!$dat_phong) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy đơn đặt phòng.',
            ], 404);
        }

        // Kiểm tra đã hủy
        if ($dat_phong->trang_thai === DatPhong::STATUS_CANCELLED) {
            return response()->json([
                'status' => true,
                'message' => 'Đơn đã được hủy trước đó.',
            ]);
        }

        // Không thể hủy nếu đã thanh toán đầy đủ
        if ($dat_phong->trang_thai === DatPhong::STATUS_FULLY_PAID) {
            return response()->json([
                'status' => false,
                'message' => 'Đơn đã thanh toán đầy đủ, không thể hủy.',
            ], 400);
        }

        // Lấy danh sách phòng để mở lại
        $list_room_ids = ChiTietDatPhong::where('id_dat_phong', $dat_phong->id)->pluck('id_phong')->toArray();
        
        // Xóa chi tiết đặt phòng
        ChiTietDatPhong::where('id_dat_phong', $dat_phong->id)->delete();
        
        // Mở lại tình trạng phòng
        if (count($list_room_ids) > 0) {
            Phong::whereIn('id', $list_room_ids)->update(['tinh_trang' => 1]);
        }

        // Cập nhật trạng thái hủy
        $dat_phong->trang_thai = DatPhong::STATUS_CANCELLED;
        $dat_phong->da_huy = 1;
        $dat_phong->save();

        // Lưu lịch sử đặt phòng
        LichSuDatPhong::create([
            'id_dat_phong' => $dat_phong->id,
            'id_nguoi_dung' => $user->id,
            'trang_thai' => 'da_huy',
            'ghi_chu' => 'Khách hàng hủy đặt phòng',
        ]);

        // Gửi thông báo hủy đặt phòng
        $this->sendBookingNotification(
            $user->id,
            $dat_phong->id,
            'da_huy',
            'Hủy đặt phòng thành công',
            "Đơn đặt phòng #{$dat_phong->ma_dat_phong} đã được hủy.",
            ['ma_dat_phong' => $dat_phong->ma_dat_phong]
        );

        return response()->json([
            'status' => true,
            'message' => 'Hủy đặt phòng thành công.',
        ]);
    }

    // =============================================================
    // USER: Lấy lịch sử đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * API: getDataDatPhongHistory - Lấy lịch sử đặt phòng
     * =================================================================
     * Mô tả: Lấy danh sách tất cả đơn đặt phòng của user
     * =================================================================
     */
    public function getDataDatPhongHistory()
    {
        $user = Auth::guard('sanctum')->user();
        
        // Query lấy đơn đặt phòng của user
        $dat_phong = DatPhong::where('dat_phongs.id_khach_hang', $user->id)
                             ->join('chi_tiet_dat_phongs', 'dat_phongs.id', 'chi_tiet_dat_phongs.id_dat_phong')
                             ->select(
                                'dat_phongs.id',
                                'dat_phongs.ma_dat_phong',
                                'dat_phongs.id_khach_hang',
                                'dat_phongs.so_nguoi_lon',
                                'dat_phongs.so_tre_em',
                                'dat_phongs.thanh_tien',
                                'dat_phongs.so_tien_da_thanh_toan',
                                'dat_phongs.phuong_thuc_thanh_toan',
                                'dat_phongs.trang_thai',
                                'dat_phongs.da_huy'
                             )
                             ->groupBy(
                                'dat_phongs.id',
                                'dat_phongs.ma_dat_phong',
                                'dat_phongs.id_khach_hang',
                                'dat_phongs.so_nguoi_lon',
                                'dat_phongs.so_tre_em',
                                'dat_phongs.thanh_tien',
                                'dat_phongs.so_tien_da_thanh_toan',
                                'dat_phongs.phuong_thuc_thanh_toan',
                                'dat_phongs.trang_thai',
                                'dat_phongs.da_huy'
                             )
                             ->orderBy('dat_phongs.id', 'desc')
                             ->get();
        
        // Xử lý dữ liệu
        foreach ($dat_phong as $item) {
            $chi_tiet = ChiTietDatPhong::where('id_dat_phong', $item->id);

            // Lấy ngày check-in/check-out
            $item->ngay_den = Carbon::parse($chi_tiet->min('ngay_den'))->format('d/m/Y');
            $item->ngay_di = Carbon::parse($chi_tiet->max('ngay_di'))->format('d/m/Y');

            // Lấy thông tin phòng đầu tiên
            $firstPhong = $chi_tiet->join('phongs', 'chi_tiet_dat_phongs.id_phong', 'phongs.id')
                                   ->select('phongs.id', 'phongs.ten_phong', 'phongs.hinh_anh')
                                   ->first();
            $item->hinh_anh = $firstPhong?->hinh_anh;
            $item->ten_phong = $firstPhong?->ten_phong;
            $item->id_phong = $firstPhong?->id;
            $item->so_phong = $chi_tiet->distinct('id_phong')->count('id_phong');

            // Tính số tiền còn lại
            $tong_tien = (double) ($item->thanh_tien ?? 0);
            $da_thanh_toan = (double) ($item->so_tien_da_thanh_toan ?? 0);
            $item->so_tien_con_lai = max($tong_tien - $da_thanh_toan, 0);
        }

        return response()->json([
            'data' => $dat_phong,
        ]);
    }
}
