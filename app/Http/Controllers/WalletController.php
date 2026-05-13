<?php
/**
 * =============================================================
 * WalletController - Controller quản lý ví tiền
 * =============================================================
 * API này dùng để: Xem số dư, nạp tiền, thanh toán bằng ví, hoàn tiền
 * Ai gọi: User (mobile app)
 * Flow: Nạp tiền → tăng balance | Thanh toán → trừ balance | Hủy → hoàn tiền
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\DatPhong;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    // =============================================================
    // USER: Lấy thông tin ví và lịch sử giao dịch
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/wallet - Lấy thông tin ví
     * =================================================================
     * Mô tả: Lấy số dư ví, lịch sử giao dịch gần đây,
     *         số thông báo chưa đọc
     * Input: Không có (lấy từ auth user)
     * Output:
     *   - wallet: Thông tin ví (số dư)
     *   - transactions: 20 giao dịch gần nhất
     *   - unread_notifications: Số thông báo chưa đọc
     * Ai gọi: User (mobile app) - màn hình Wallet
     * =================================================================
     */
    public function index(Request $request)
    {
        // Lấy user hiện tại từ token
        $user = Auth::guard('sanctum')->user();
        
        // Chưa đăng nhập → báo lỗi
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Lấy hoặc tạo ví cho user (firstOrCreateForUser)
        $wallet = Wallet::firstOrCreateForUser($user->id);
        
        // Lấy 20 giao dịch gần đây nhất
        $transactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Đếm thông báo chưa đọc
        $unreadNotifications = Notification::unreadCount($user->id);

        return response()->json([
            'success' => true,
            'data' => [
                'wallet' => $wallet,
                'transactions' => $transactions,
                'unread_notifications' => $unreadNotifications,
            ],
        ]);
    }

    // =============================================================
    // USER: Lấy lịch sử giao dịch (phân trang)
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/wallet/transactions - Lấy lịch sử giao dịch
     * =================================================================
     * Mô tả: Lấy danh sách giao dịch có phân trang
     * Input:
     *   - per_page: Số giao dịch mỗi trang (default: 20)
     * Output: Danh sách giao dịch (phân trang)
     * Ai gọi: User (mobile app) - xem chi tiết lịch sử giao dịch
     * =================================================================
     */
    public function transactions(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Số giao dịch mỗi trang (mặc định 20)
        $perPage = $request->input('per_page', 20);
        
        // Query lấy giao dịch, sắp xếp mới nhất trước, phân trang
        $transactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transactions,
        ]);
    }

    // =============================================================
    // USER: Nạp tiền vào ví
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/wallet/deposit - Nạp tiền
     * =================================================================
     * Mô tả: Cộng tiền vào ví, tạo giao dịch, gửi thông báo
     * Input:
     *   - amount: Số tiền nạp (10,000 - 100,000,000 VNĐ)
     * Output:
     *   - balance: Số dư mới
     *   - transaction: Thông tin giao dịch
     * Ai gọi: User (mobile app) - bấm nạp tiền
     * =================================================================
     */
    public function deposit(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        // Validate số tiền: tối thiểu 10k, tối đa 100tr
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:100000000',
        ], [
            'amount.min' => 'Số tiền nạp tối thiểu là 10,000 VNĐ',
            'amount.max' => 'Số tiền nạp tối đa là 100,000,000 VNĐ',
        ]);

        try {
            // Bắt đầu transaction để đảm bảo tính toàn vẹn dữ liệu
            DB::beginTransaction();

            // Lấy hoặc tạo ví
            $wallet = Wallet::firstOrCreateForUser($user->id);
            $amount = (float) $request->amount;

            // Cộng tiền vào ví
            $wallet->balance += $amount;
            $wallet->save();

            // Tạo transaction ghi nhận việc nạp tiền
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => Transaction::TYPE_DEPOSIT, // = 'deposit'
                'description' => 'Nạp tiền vào ví',
                'status' => Transaction::STATUS_COMPLETED, // = 'completed'
            ]);

            // Tạo thông báo cho user
            $this->createNotification(
                $user->id,
                'Nạp tiền thành công',
                'Bạn đã nạp ' . number_format($amount) . ' VNĐ vào ví',
                Notification::TYPE_PAYMENT, // = 'payment'
                ['type' => 'deposit', 'amount' => $amount]
            );

            // Lưu thành công → commit
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nạp tiền thành công',
                'data' => [
                    'balance' => $wallet->balance,
                    'transaction' => $transaction,
                ],
            ]);
        } catch (\Exception $e) {
            // Có lỗi → rollback (hủy bỏ mọi thay đổi)
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Nạp tiền thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Thanh toán booking bằng ví
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/wallet/pay - Thanh toán bằng ví
     * =================================================================
     * Mô tả: Trừ tiền từ ví để thanh toán booking,
     *         cập nhật trạng thái booking thành "đã xác nhận"
     * Input:
     *   - booking_id: ID đặt phòng cần thanh toán
     * Output:
     *   - balance: Số dư mới
     *   - booking: Thông tin booking đã cập nhật
     *   - transaction: Thông tin giao dịch
     * Ai gọi: User (mobile app) - chọn thanh toán bằng ví
     * =================================================================
     */
    public function pay(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $request->validate([
            'booking_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // Tìm booking theo ID và user hiện tại
            $booking = DatPhong::where('id', $request->booking_id)
                ->where('nguoi_dung_id', $user->id)
                ->first();

            // Không tìm thấy booking
            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đặt phòng',
                ], 404);
            }

            // Booking đã bị hủy
            if ($booking->trang_thai === 'da_huy') {
                return response()->json([
                    'success' => false,
                    'message' => 'Đặt phòng đã bị hủy',
                ], 400);
            }

            // Lấy ví của user
            $wallet = Wallet::firstOrCreateForUser($user->id);
            $amount = (float) $booking->tong_tien;

            // Kiểm tra số dư có đủ không
            if ($wallet->balance < $amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Số dư không đủ. Vui lòng nạp thêm tiền.',
                ], 400);
            }

            // Trừ tiền từ ví
            $wallet->balance -= $amount;
            $wallet->save();

            // Cập nhật trạng thái booking thành "đã xác nhận"
            $booking->update([
                'trang_thai' => 'da_xac_nhan',
                'phuong_thuc_thanh_toan' => 'wallet',
            ]);

            // Tạo transaction ghi nhận việc thanh toán
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => Transaction::TYPE_PAYMENT, // = 'payment'
                'description' => 'Thanh toán đặt phòng #' . $booking->id,
                'reference_id' => $booking->id,
                'status' => Transaction::STATUS_COMPLETED,
            ]);

            // Tạo thông báo cho user
            $this->createNotification(
                $user->id,
                'Thanh toán thành công',
                'Bạn đã thanh toán ' . number_format($amount) . ' VNĐ cho đặt phòng #' . $booking->id,
                Notification::TYPE_PAYMENT,
                ['type' => 'payment', 'booking_id' => $booking->id, 'amount' => $amount]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Thanh toán thành công',
                'data' => [
                    'balance' => $wallet->balance,
                    'booking' => $booking,
                    'transaction' => $transaction,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Thanh toán thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Hoàn tiền (khi hủy booking)
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/wallet/refund - Hoàn tiền
     * =================================================================
     * Mô tả: Cộng lại tiền vào ví khi booking bị hủy
     * Input:
     *   - booking_id: ID đặt phòng cần hoàn tiền
     * Output:
     *   - balance: Số dư mới
     *   - transaction: Thông tin giao dịch hoàn tiền
     * Ai gọi: Admin (web) hoặc hệ thống - khi hủy booking
     * =================================================================
     */
    public function refund(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $request->validate([
            'booking_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // Tìm booking
            $booking = DatPhong::where('id', $request->booking_id)
                ->where('nguoi_dung_id', $user->id)
                ->first();

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đặt phòng',
                ], 404);
            }

            // Đã hủy rồi thì không cần hoàn nữa
            if ($booking->trang_thai === 'da_huy') {
                return response()->json([
                    'success' => false,
                    'message' => 'Đặt phòng đã bị hủy trước đó',
                ], 400);
            }

            // Kiểm tra xem booking đã từng thanh toán bằng ví chưa
            $paymentTransaction = Transaction::where('reference_id', $booking->id)
                ->where('type', Transaction::TYPE_PAYMENT)
                ->where('status', Transaction::STATUS_COMPLETED)
                ->first();

            if (!$paymentTransaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking này chưa được thanh toán bằng ví',
                ], 400);
            }

            $wallet = Wallet::firstOrCreateForUser($user->id);
            $amount = (float) $booking->tong_tien;

            // Cộng tiền hoàn vào ví
            $wallet->balance += $amount;
            $wallet->save();

            // Cập nhật trạng thái booking
            $booking->update([
                'trang_thai' => 'da_huy',
            ]);

            // Tạo transaction hoàn tiền
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'type' => Transaction::TYPE_REFUND, // = 'refund'
                'description' => 'Hoàn tiền đặt phòng #' . $booking->id,
                'reference_id' => $booking->id,
                'status' => Transaction::STATUS_COMPLETED,
            ]);

            // Tạo thông báo cho user
            $this->createNotification(
                $user->id,
                'Hoàn tiền thành công',
                'Bạn đã được hoàn ' . number_format($amount) . ' VNĐ vào ví',
                Notification::TYPE_PAYMENT,
                ['type' => 'refund', 'booking_id' => $booking->id, 'amount' => $amount]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hoàn tiền thành công',
                'data' => [
                    'balance' => $wallet->balance,
                    'transaction' => $transaction,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Hoàn tiền thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // Hàm nội bộ: Tạo thông báo
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Tạo thông báo cho user
     * =================================================================
     * Mô tả: Tạo một thông báo mới trong database
     * Input:
     *   - userId: ID user
     *   - title: Tiêu đề thông báo
     *   - body: Nội dung thông báo
     *   - type: Loại thông báo (payment, booking, ...)
     *   - data: Dữ liệu kèm theo
     * Output: Notification đã tạo
     * =================================================================
     */
    private function createNotification($userId, $title, $body, $type, $data = [])
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'type' => $type,
            'data' => $data,
            'is_read' => false,
        ]);
    }
}
