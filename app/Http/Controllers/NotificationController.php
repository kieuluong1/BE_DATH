<?php
/**
 * =============================================================
 * NotificationController - Controller quản lý thông báo
 * =============================================================
 * API này dùng để: Lưu token FCM, lấy danh sách thông báo,
 *                   đánh dấu đã đọc, xóa thông báo
 * Ai gọi: User (mobile app), Admin (khi gửi notification)
 * Flow: Khi admin xác nhận/hủy → gửi notification cho user
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use App\Models\Notification;
use App\Services\FCMService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // =============================================================
    // Khởi tạo FCM Service để gửi push notification
    // =============================================================
    protected $fcmService;

    public function __construct()
    {
        $this->fcmService = new FCMService();
    }

    // =============================================================
    // USER: Lưu FCM token của user
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/notifications/save-token - Lưu FCM token
     * =================================================================
     * Mô tả: Lưu FCM token của user vào database để gửi push notification
     * Input:
     *   - fcm_token: Token từ Firebase Cloud Messaging
     * Output: Thông báo lưu thành công
     * Ai gọi: User (mobile app) - khi đăng nhập app lần đầu
     * Ghi chú: Token sẽ được dùng để gửi notification qua FCM
     * =================================================================
     */
    public function saveToken(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        try {
            // Cập nhật FCM token cho user
            NguoiDung::where('id', $user->id)->update([
                'fcm_token' => $request->fcm_token,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Token đã được lưu',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lưu token thất bại',
            ], 500);
        }
    }

    // =============================================================
    // USER: Lấy danh sách thông báo
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/notifications - Danh sách thông báo
     * =================================================================
     * Mô tả: Lấy danh sách thông báo của user (phân trang)
     * Input:
     *   - per_page: Số thông báo mỗi trang (default: 20)
     * Output: Danh sách thông báo (mới nhất trước)
     * Ai gọi: User (mobile app) - màn hình Notifications
     * =================================================================
     */
    public function index(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Số thông báo mỗi trang
        $perPage = $request->input('per_page', 20);
        
        // Query lấy thông báo của user, sắp xếp mới nhất trước, phân trang
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    // =============================================================
    // USER: Lấy số thông báo chưa đọc
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/notifications/unread-count - Số thông báo chưa đọc
     * =================================================================
     * Mô tả: Đếm số thông báo chưa đọc của user
     * Input: Không có
     * Output: Số lượng thông báo chưa đọc
     * Ai gọi: User (mobile app) - hiển thị badge trên icon thông báo
     * =================================================================
     */
    public function unreadCount()
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Đếm số thông báo có is_read = false
        $count = Notification::unreadCount($user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'count' => $count,
            ],
        ]);
    }

    // =============================================================
    // USER: Đánh dấu 1 thông báo đã đọc
    // =============================================================
    
    /**
     * =================================================================
     * API: PUT /api/notifications/{id}/mark-read - Đánh dấu đã đọc
     * =================================================================
     * Mô tả: Đánh dấu một thông báo cụ thể là đã đọc
     * Input: ID thông báo (URL param)
     * Output: Thông báo thành công
     * Ai gọi: User (mobile app) - khi tap vào 1 thông báo
     * =================================================================
     */
    public function markAsRead($id)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Tìm thông báo (thuộc user hiện tại)
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông báo',
            ], 404);
        }

        // Cập nhật is_read = true
        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu đã đọc',
        ]);
    }

    // =============================================================
    // USER: Đánh dấu tất cả thông báo đã đọc
    // =============================================================
    
    /**
     * =================================================================
     * API: PUT /api/notifications/mark-all-read - Đánh dấu tất cả đã đọc
     * =================================================================
     * Mô tả: Đánh dấu tất cả thông báo của user là đã đọc
     * Input: Không có
     * Output: Thông báo thành công
     * Ai gọi: User (mobile app) - bấm nút "Đánh dấu tất cả đã đọc"
     * =================================================================
     */
    public function markAllAsRead()
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Cập nhật tất cả thông báo chưa đọc thành đã đọc
        Notification::markAllAsRead($user->id);

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu tất cả đã đọc',
        ]);
    }

    // =============================================================
    // USER: Xóa 1 thông báo
    // =============================================================
    
    /**
     * =================================================================
     * API: DELETE /api/notifications/{id} - Xóa thông báo
     * =================================================================
     * Mô tả: Xóa một thông báo cụ thể
     * Input: ID thông báo (URL param)
     * Output: Thông báo thành công
     * Ai gọi: User (mobile app) - swipe hoặc bấm xóa thông báo
     * =================================================================
     */
    public function destroy($id)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Tìm thông báo (thuộc user hiện tại)
        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông báo',
            ], 404);
        }

        // Xóa thông báo
        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa thông báo',
        ]);
    }

    // =============================================================
    // ADMIN/SYSTEM: Gửi thông báo cho user (dùng nội bộ)
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Gửi thông báo cho user
     * =================================================================
     * Mô tả: Lưu thông báo vào DB + gửi FCM notification
     * Input:
     *   - userId: ID người dùng
     *   - title: Tiêu đề thông báo
     *   - body: Nội dung thông báo
     *   - type: Loại thông báo (general, booking, payment...)
     *   - data: Dữ liệu kèm theo
     * Output: Notification đã tạo hoặc false
     * Ai gọi: Các controller khác (BookingController, WalletController...)
     * =================================================================
     */
    public function sendToUser($userId, $title, $body, $type = 'general', $data = [])
    {
        // Tìm user
        $user = NguoiDung::find($userId);
        
        // User không tồn tại hoặc không có FCM token → bỏ qua
        if (!$user || !$user->fcm_token) {
            return false;
        }

        // Lưu thông báo vào database
        $notification = Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => $data,
            'is_read' => false,
        ]);

        // Gửi FCM notification (push notification trên điện thoại)
        $this->fcmService->sendToToken(
            $user->fcm_token,
            $title,
            $body,
            array_merge($data, ['notification_id' => $notification->id])
        );

        return $notification;
    }

    // =============================================================
    // ADMIN/SYSTEM: Gửi thông báo booking cho user
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Gửi thông báo liên quan đến booking
     * =================================================================
     * Mô tả: Gửi notification cho user khi có cập nhật về booking
     * Input:
     *   - userId: ID người dùng
     *   - bookingId: ID đặt phòng
     *   - status: Trạng thái (da_xac_nhan, da_huy, da_thanh_toan...)
     *   - message: Tin nhắn tùy chỉnh (optional)
     * Output: Notification đã tạo
     * Ai gọi: AdminController khi xác nhận/hủy booking
     * =================================================================
     */
    public function sendBookingNotification($userId, $bookingId, $status, $message = null)
    {
        // Map status → tiêu đề thông báo
        $titles = [
            'da_xac_nhan' => 'Đặt phòng đã được xác nhận',
            'da_huy' => 'Đặt phòng đã bị hủy',
            'da_thanh_toan' => 'Thanh toán thành công',
            'nhan_phong' => 'Nhận phòng thành công',
            'tra_phong' => 'Trả phòng thành công',
        ];

        // Lấy tiêu đề theo status, mặc định là "Thông báo đặt phòng"
        $title = $titles[$status] ?? 'Thông báo đặt phòng';
        
        // Nội dung: dùng message truyền vào hoặc tạo mặc định
        $body = $message ?? "Đơn đặt phòng #{$bookingId} của bạn đã được cập nhật";

        // Gọi hàm gửi notification
        return $this->sendToUser($userId, $title, $body, 'booking', [
            'booking_id' => $bookingId,
            'status' => $status,
        ]);
    }
}
