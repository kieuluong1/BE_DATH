<?php
/**
 * =============================================================
 * BankAccountController - Controller quản lý tài khoản ngân hàng
 * =============================================================
 * API này dùng để: Thêm, sửa, xóa, đặt mặc định tài khoản ngân hàng
 * Ai gọi: User (mobile app) - trong mục "Tài khoản ngân hàng"
 * Mục đích: User thêm tài khoản để nhận tiền hoàn/khi rút tiền từ ví
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BankAccountController extends Controller
{
    // =============================================================
    // USER: Lấy danh sách tài khoản ngân hàng
    // =============================================================
    
    /**
     * =================================================================
     * API: GET /api/bank-accounts - Danh sách tài khoản
     * =================================================================
     * Mô tả: Lấy danh sách tài khoản ngân hàng của user,
     *         sắp xếp: tài khoản mặc định lên đầu
     * Input: Không có
     * Output: Danh sách bank accounts
     * Ai gọi: User (mobile app) - màn hình BankAccountScreen
     * =================================================================
     */
    public function index(Request $request)
    {
        try {
            // Lấy user hiện tại
            $user = Auth::guard('sanctum')->user();
            
            // Chưa đăng nhập → báo lỗi
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập',
                ], 401);
            }

            // Query lấy tài khoản: ưu tiên mặc định, sau đó theo thời gian tạo
            $bankAccounts = BankAccount::where('user_id', $user->id)
                ->orderBy('is_default', 'desc')      // Mặc định lên đầu
                ->orderBy('created_at', 'desc')      // Mới nhất lên đầu
                ->get();

            return response()->json([
                'success' => true,
                'data' => $bankAccounts,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi lấy danh sách: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Thêm tài khoản ngân hàng mới
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/bank-accounts - Thêm tài khoản
     * =================================================================
     * Mô tả: Thêm tài khoản ngân hàng mới cho user
     * Input:
     *   - bank_name: Tên ngân hàng (VD: TPBank, Vietcombank)
     *   - account_number: Số tài khoản
     *   - account_holder: Tên chủ tài khoản
     *   - branch: Chi nhánh (optional)
     *   - is_default: Có đặt làm mặc định không (optional)
     * Output: Thông tin tài khoản đã tạo
     * Ai gọi: User (mobile app) - bấm "Thêm tài khoản"
     * =================================================================
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập',
                ], 401);
            }

            // Validate dữ liệu đầu vào
            $validator = Validator::make($request->all(), [
                'bank_name' => 'required|string|max:100',
                'account_number' => 'required|string|max:50',
                'account_holder' => 'required|string|max:100',
                'branch' => 'nullable|string|max:200',
            ], [
                'bank_name.required' => 'Vui lòng chọn ngân hàng',
                'account_number.required' => 'Số tài khoản không được trống',
                'account_holder.required' => 'Tên chủ tài khoản không được trống',
            ]);

            // Validate thất bại → trả lỗi đầu tiên
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Kiểm tra số tài khoản đã tồn tại chưa (cùng user)
            $exists = BankAccount::where('user_id', $user->id)
                ->where('account_number', $request->account_number)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Số tài khoản này đã được thêm trước đó',
                ], 422);
            }

            // Nếu là tài khoản đầu tiên → auto đặt làm mặc định
            $isFirstAccount = BankAccount::where('user_id', $user->id)->count() === 0;
            $isDefault = $request->is_default == 1 || $isFirstAccount;

            // Tạo tài khoản mới
            $bankAccount = BankAccount::create([
                'user_id' => $user->id,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_holder' => $request->account_holder,
                'branch' => $request->branch,
                'is_default' => $isDefault,
            ]);

            // Nếu đặt làm mặc định → bỏ mặc định tài khoản cũ
            if ($isDefault && !$isFirstAccount) {
                BankAccount::where('user_id', $user->id)
                    ->where('id', '!=', $bankAccount->id)
                    ->update(['is_default' => false]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Thêm tài khoản thành công',
                'data' => $bankAccount,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi thêm tài khoản: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Cập nhật tài khoản ngân hàng
    // =============================================================
    
    /**
     * =================================================================
     * API: PUT /api/bank-accounts/{id} - Sửa tài khoản
     * =================================================================
     * Mô tả: Cập nhật thông tin tài khoản ngân hàng
     * Input:
     *   - bank_name: Tên ngân hàng
     *   - account_number: Số tài khoản
     *   - account_holder: Tên chủ tài khoản
     *   - branch: Chi nhánh
     * Output: Thông tin tài khoản đã cập nhật
     * Ai gọi: User (mobile app) - bấm "Sửa" tài khoản
     * =================================================================
     */
    public function update(Request $request, $id)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập',
                ], 401);
            }

            // Tìm tài khoản (thuộc user hiện tại)
            $bankAccount = BankAccount::where('id', $id)
                ->where('user_id', $user->id)
                ->first();

            if (!$bankAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy tài khoản',
                ], 404);
            }

            // Validate dữ liệu
            $validator = Validator::make($request->all(), [
                'bank_name' => 'required|string|max:100',
                'account_number' => 'required|string|max:50',
                'account_holder' => 'required|string|max:100',
                'branch' => 'nullable|string|max:200',
            ], [
                'bank_name.required' => 'Vui lòng chọn ngân hàng',
                'account_number.required' => 'Số tài khoản không được trống',
                'account_holder.required' => 'Tên chủ tài khoản không được trống',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }

            // Cập nhật thông tin
            $bankAccount->update([
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_holder' => $request->account_holder,
                'branch' => $request->branch,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật thành công',
                'data' => $bankAccount->fresh(), // Trả về bản ghi đã cập nhật
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi cập nhật: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Xóa tài khoản ngân hàng
    // =============================================================
    
    /**
     * =================================================================
     * API: DELETE /api/bank-accounts/{id} - Xóa tài khoản
     * =================================================================
     * Mô tả: Xóa tài khoản ngân hàng của user
     * Input: ID tài khoản cần xóa (URL param)
     * Output: Thông báo xóa thành công
     * Ai gọi: User (mobile app) - bấm "Xóa" tài khoản
     * Lưu ý: Nếu xóa tài khoản mặc định → tự động đặt tài khoản gần nhất làm mặc định
     * =================================================================
     */
    public function destroy($id)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập',
                ], 401);
            }

            // Tìm tài khoản thuộc user
            $bankAccount = BankAccount::where('id', $id)
                ->where('user_id', $user->id)
                ->first();

            if (!$bankAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy tài khoản',
                ], 404);
            }

            // Lưu lại flag xem có phải tài khoản mặc định không
            $wasDefault = $bankAccount->is_default;
            
            // Xóa tài khoản
            $bankAccount->delete();

            // Nếu xóa tài khoản mặc định → đặt tài khoản gần nhất làm mặc định
            if ($wasDefault) {
                $nextAccount = BankAccount::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($nextAccount) {
                    $nextAccount->update(['is_default' => true]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Xóa tài khoản thành công',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi khi xóa: ' . $e->getMessage(),
            ], 500);
        }
    }

    // =============================================================
    // USER: Đặt tài khoản mặc định
    // =============================================================
    
    /**
     * =================================================================
     * API: POST /api/bank-accounts/{id}/set-default - Đặt mặc định
     * =================================================================
     * Mô tả: Đặt một tài khoản làm mặc định (chỉ 1 tài khoản mặc định)
     * Input: ID tài khoản (URL param)
     * Output: Thông báo thành công
     * Ai gọi: User (mobile app) - bấm "Đặt làm mặc định"
     * =================================================================
     */
    public function setDefault($id)
    {
        try {
            $user = Auth::guard('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng đăng nhập',
                ], 401);
            }

            // Tìm tài khoản thuộc user
            $bankAccount = BankAccount::where('id', $id)
                ->where('user_id', $user->id)
                ->first();

            if (!$bankAccount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy tài khoản',
                ], 404);
            }

            // Sử dụng DB transaction để đảm bảo tính nhất quán
            DB::transaction(function () use ($user, $bankAccount) {
                // Bỏ mặc định tất cả tài khoản của user
                BankAccount::where('user_id', $user->id)
                    ->update(['is_default' => false]);

                // Đặt tài khoản này làm mặc định
                $bankAccount->update(['is_default' => true]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Đặt làm tài khoản mặc định thành công',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
