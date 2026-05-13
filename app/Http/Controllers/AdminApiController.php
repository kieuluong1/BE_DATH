<?php

namespace App\Http\Controllers;

use App\Models\DatPhong;
use App\Models\DanhGia;
use App\Models\LoaiPhong;
use App\Models\LichSuDatPhong;
use App\Models\NguoiDung;
use App\Models\Phong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminApiController extends Controller
{
    // ============================================================
    //  XÁC THỰC ADMIN
    // ============================================================

    /**
     * POST /api/admin/dang-nhap
     * Body: { email, password }
     */
    public function dangNhap(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = NguoiDung::where('email', $request->email)
            ->where('is_admin', 1)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Email hoặc mật khẩu không đúng.',
            ], 401);
        }

        if ((int) $admin->tinh_trang !== 1) {
            return response()->json([
                'status'  => false,
                'message' => 'Tài khoản admin đã bị khóa.',
            ], 403);
        }

        // Xóa token cũ, tạo token mới
        $admin->tokens()->delete();
        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Đăng nhập thành công.',
            'token'   => $token,
            'admin'   => [
                'id'     => $admin->id,
                'ho_ten' => $admin->ho_ten,
                'email'  => $admin->email,
            ],
        ]);
    }

    /**
     * GET /api/admin/thong-tin
     * Header: Authorization: Bearer {token}
     */
    public function thongTin(Request $request)
    {
        $admin = Auth::guard('sanctum')->user();

        if (!$admin || (int) $admin->is_admin !== 1) {
            return response()->json([
                'status'  => false,
                'message' => 'Không có quyền truy cập.',
            ], 403);
        }

        return response()->json([
            'status' => true,
            'admin'  => $admin,
        ]);
    }

    /**
     * POST /api/admin/dang-xuat
     * Header: Authorization: Bearer {token}
     */
    public function dangXuat(Request $request)
    {
        $admin = Auth::guard('sanctum')->user();

        if ($admin) {
            $admin->currentAccessToken()->delete();
        }

        return response()->json([
            'status'  => true,
            'message' => 'Đăng xuất thành công.',
        ]);
    }

    // ============================================================
    //  QUẢN LÝ PHÒNG
    // ============================================================

    /**
     * GET /api/admin/danh-sach-phong?q=&status=&page=
     */
    public function danhSachPhong(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->orderBy('phongs.id', 'desc');

        if ($keyword = trim((string) $request->get('q', ''))) {
            $query->where('phongs.ten_phong', 'like', '%' . $keyword . '%');
        }

        $status = $request->get('status', '');
        if ($status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $query->where('phongs.tinh_trang', (int) $status);
        }

        $perPage = (int) $request->get('per_page', 15);
        $list = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $list,
        ]);
    }

    /**
     * GET /api/admin/chi-tiet-phong/{id}
     */
    public function chiTietPhong($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $phong = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->where('phongs.id', $id)
            ->first();

        if (!$phong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy phòng.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $phong,
        ]);
    }

    /**
     * POST /api/admin/tao-phong
     * Body: { ten_phong, loai_phong_id, tinh_trang, dien_tich, dich_vu, vi_tri, hinh_anh, mo_ta, gia_phong, gia_khuyen_mai }
     */
    public function taoPhong(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'ten_phong'     => 'required|string|max:255',
            'loai_phong_id' => 'required|integer|exists:loai_phongs,id',
            'tinh_trang'    => 'required|in:0,1',
            'dien_tich'     => 'nullable|numeric|min:0',
            'dich_vu'       => 'nullable|string',
            'vi_tri'        => 'nullable|integer|min:0',
            'hinh_anh'      => 'nullable|string|max:1000',
            'mo_ta'         => 'nullable|string',
            'gia_phong'     => 'required|numeric|min:0',
            'gia_khuyen_mai'=> 'nullable|numeric|min:0',
        ]);

        $phong = Phong::create([
            'ten_phong'      => $request->ten_phong,
            'loai_phong_id'  => $request->loai_phong_id,
            'tinh_trang'     => (int) $request->tinh_trang,
            'dien_tich'      => $request->dien_tich ?? 0,
            'dich_vu'        => $request->dich_vu,
            'vi_tri'         => $request->vi_tri,
            'hinh_anh'       => $request->hinh_anh,
            'mo_ta'          => $request->mo_ta,
            'gia_phong'      => $request->gia_phong,
            'gia_khuyen_mai' => $request->gia_khuyen_mai,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Tạo phòng thành công.',
            'data'    => $phong,
        ], 201);
    }

    /**
     * POST /api/admin/cap-nhat-phong/{id}
     * Body: các trường muốn cập nhật
     */
    public function capNhatPhong(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $phong = Phong::find($id);
        if (!$phong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy phòng.',
            ], 404);
        }

        $request->validate([
            'ten_phong'     => 'sometimes|required|string|max:255',
            'loai_phong_id' => 'sometimes|required|integer|exists:loai_phongs,id',
            'tinh_trang'    => 'sometimes|required|in:0,1',
            'dien_tich'     => 'nullable|numeric|min:0',
            'dich_vu'       => 'nullable|string',
            'vi_tri'        => 'nullable|integer|min:0',
            'hinh_anh'      => 'nullable|string|max:1000',
            'mo_ta'         => 'nullable|string',
            'gia_phong'     => 'sometimes|required|numeric|min:0',
            'gia_khuyen_mai'=> 'nullable|numeric|min:0',
        ]);

        $phong->update($request->only([
            'ten_phong',
            'loai_phong_id',
            'tinh_trang',
            'dien_tich',
            'dich_vu',
            'vi_tri',
            'hinh_anh',
            'mo_ta',
            'gia_phong',
            'gia_khuyen_mai',
        ]));

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật phòng thành công.',
            'data'    => $phong->fresh(),
        ]);
    }

    /**
     * POST /api/admin/xoa-phong/{id}
     */
    public function xoaPhong($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $phong = Phong::find($id);
        if (!$phong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy phòng.',
            ], 404);
        }

        $phong->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa phòng thành công.',
        ]);
    }

    /**
     * POST /api/admin/cap-nhat-tinh-trang-phong/{id}
     * Body: { tinh_trang: 0|1 }
     */
    public function capNhatTinhTrangPhong(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'tinh_trang' => 'required|in:0,1',
        ]);

        $phong = Phong::find($id);
        if (!$phong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy phòng.',
            ], 404);
        }

        $phong->tinh_trang = (int) $request->tinh_trang;
        $phong->save();

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật tình trạng phòng thành công.',
            'data'    => $phong,
        ]);
    }

    // ============================================================
    //  QUẢN LÝ NGƯỜI DÙNG
    // ============================================================

    /**
     * GET /api/admin/danh-sach-nguoi-dung?q=&status=&page=
     */
    public function danhSachNguoiDung(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = NguoiDung::where('is_admin', 0)->orderBy('id', 'desc');

        if ($keyword = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($keyword) {
                $q->where('ho_ten', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%')
                  ->orWhere('so_dien_thoai', 'like', '%' . $keyword . '%');
            });
        }

        $status = $request->get('status', '');
        if ($status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $query->where('tinh_trang', (int) $status);
        }

        $perPage = (int) $request->get('per_page', 15);
        $list = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $list,
        ]);
    }

    /**
     * POST /api/admin/xoa-nguoi-dung/{id}
     */
    public function xoaNguoiDung($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user = NguoiDung::where('id', $id)->where('is_admin', 0)->first();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy người dùng.',
            ], 404);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa người dùng thành công.',
        ]);
    }

    /**
     * POST /api/admin/cap-nhat-role-nguoi-dung/{id}
     * Body: { is_admin: 0|1 }
     */
    public function capNhatRoleNguoiDung(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'is_admin' => 'required|in:0,1',
        ]);

        $user = NguoiDung::where('id', $id)->first();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy người dùng.',
            ], 404);
        }

        $user->is_admin = (int) $request->is_admin;
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => $request->is_admin == 1 ? 'Đã cập nhật thành admin.' : 'Đã cập nhật thành user.',
            'data'    => $user,
        ]);
    }

    /**
     * POST /api/admin/khoa-nguoi-dung/{id}
     */
    public function khoaNguoiDung($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user = NguoiDung::where('id', $id)->where('is_admin', 0)->first();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy người dùng.',
            ], 404);
        }

        $user->tinh_trang = 0;
        $user->save();

        // Thu hồi tất cả token của người dùng này
        $user->tokens()->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Khóa tài khoản thành công.',
        ]);
    }

    /**
     * POST /api/admin/mo-khoa-nguoi-dung/{id}
     */
    public function moKhoaNguoiDung($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $user = NguoiDung::where('id', $id)->where('is_admin', 0)->first();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy người dùng.',
            ], 404);
        }

        $user->tinh_trang = 1;
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'Mở khóa tài khoản thành công.',
        ]);
    }

    // ============================================================
    //  QUẢN LÝ ĐẶT PHÒNG
    // ============================================================

    /**
     * GET /api/admin/danh-sach-dat-phong?status=&page=
     */
    public function danhSachDatPhong(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = \App\Models\DatPhong::with([
                'chiTietDatPhong.phong',
            ])
            ->join('nguoi_dungs', 'dat_phongs.id_khach_hang', 'nguoi_dungs.id')
            ->select(
                'dat_phongs.*',
                'nguoi_dungs.ho_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai as sdt_khach_hang'
            )
            ->orderBy('dat_phongs.id', 'desc');

        $status = $request->get('status', '');
        if ($status !== '') {
            $query->where('dat_phongs.trang_thai', $status);
        }

        $perPage = (int) $request->get('per_page', 15);
        $list = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $list,
        ]);
    }

    /**
     * POST /api/admin/cap-nhat-trang-thai-dat-phong/{id}
     * Body: { trang_thai: "da_xac_nhan"|"da_huy"|"da_thanh_toan" }
     */
    public function capNhatTrangThaiDatPhong(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $request->validate([
            'trang_thai' => 'required|in:pending_payment,deposit_paid,fully_paid,confirmed,cancelled',
        ]);

        $datPhong = \App\Models\DatPhong::with(['chiTietDatPhong.phong.loaiPhong'])->find($id);
        if (!$datPhong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy đơn đặt phòng.',
            ], 404);
        }

        $trangThaiCu = $datPhong->trang_thai;

        // Xử lý theo trạng thái
        switch ($request->trang_thai) {
            case 'cancelled':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_CANCELLED;
                $datPhong->da_huy = 1;
                break;
                
            case 'deposit_paid':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_DEPOSIT_PAID;
                $datPhong->da_huy = 0;
                if (empty($datPhong->so_tien_da_thanh_toan)) {
                    $datPhong->so_tien_da_thanh_toan = $datPhong->thanh_tien * 0.3;
                }
                break;
                
            case 'fully_paid':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_FULLY_PAID;
                $datPhong->da_huy = 0;
                $datPhong->so_tien_da_thanh_toan = $datPhong->thanh_tien;
                if (empty($datPhong->phuong_thuc_thanh_toan)) {
                    $datPhong->phuong_thuc_thanh_toan = 'qr';
                }
                break;
                
            case 'confirmed':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_CONFIRMED;
                $datPhong->da_huy = 0;
                break;
                
            case 'pending_payment':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_PENDING_PAYMENT;
                $datPhong->da_huy = 0;
                break;
        }
        $datPhong->save();

        // Lưu lịch sử
        \App\Models\LichSuDatPhong::create([
            'id_dat_phong' => $datPhong->id,
            'trang_thai' => $request->trang_thai,
            'ghi_chu' => "Admin đổi: {$trangThaiCu} → {$request->trang_thai}",
        ]);

        // Load lại dữ liệu mới
        $datPhong->refresh();
        $datPhong->load(['chiTietDatPhong.phong.loaiPhong']);

        return response()->json([
            'status'  => true,
            'message' => 'Cập nhật trạng thái thành công.',
            'data'    => $datPhong,
        ]);
    }

    /**
     * POST /api/admin/xoa-dat-phong/{id}
     */
    public function xoaDatPhong($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $datPhong = DatPhong::find($id);
        if (!$datPhong) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy đơn đặt phòng.',
            ], 404);
        }

        // Xóa chi tiết đặt phòng trước
        \App\Models\ChiTietDatPhong::where('id_dat_phong', $id)->delete();
        // Xóa lịch sử đặt phòng
        LichSuDatPhong::where('id_dat_phong', $id)->delete();
        // Xóa đặt phòng
        $datPhong->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa đặt phòng thành công.',
        ]);
    }

    // ============================================================
    //  QUẢN LÝ ĐÁNH GIÁ (REVIEWS)
    // ============================================================

    /**
     * GET /api/admin/danh-sach-danh-gia?rating=&page=
     */
    public function danhSachDanhGia(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $query = DanhGia::join('nguoi_dungs', 'danh_gias.id_nguoi_dung', 'nguoi_dungs.id')
            ->join('phongs', 'danh_gias.id_phong', 'phongs.id')
            ->select(
                'danh_gias.id',
                'danh_gias.id_phong',
                'danh_gias.id_nguoi_dung',
                'danh_gias.so_sao',
                'danh_gias.noi_dung',
                'danh_gias.created_at',
                'nguoi_dungs.ho_ten as ten_nguoi_dung',
                'nguoi_dungs.email as email_nguoi_dung',
                'phongs.ten_phong',
                'phongs.hinh_anh'
            )
            ->orderBy('danh_gias.id', 'desc');

        $rating = $request->get('rating', '');
        if ($rating !== '' && in_array((string) $rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('danh_gias.so_sao', (int) $rating);
        }

        $perPage = (int) $request->get('per_page', 15);
        $list = $query->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $list,
        ]);
    }

    /**
     * POST /api/admin/xoa-danh-gia/{id}
     */
    public function xoaDanhGia($id)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $danhGia = DanhGia::find($id);
        if (!$danhGia) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy đánh giá.',
            ], 404);
        }

        // Xóa lịch sử đánh giá trước
        \App\Models\LichSuDanhGia::where('id_danh_gia', $id)->delete();
        // Xóa đánh giá
        $danhGia->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Xóa đánh giá thành công.',
        ]);
    }

    // ============================================================
    //  THỐNG KÊ DASHBOARD
    // ============================================================

    /**
     * GET /api/admin/thong-ke
     */
    public function thongKe(Request $request)
    {
        if (!$this->isAdmin()) {
            return $this->unauthorizedResponse();
        }

        $tong_phong        = Phong::count();
        $phong_con         = Phong::where('tinh_trang', 1)->count();
        $phong_het         = Phong::where('tinh_trang', 0)->count();
        $tong_nguoi_dung   = NguoiDung::where('is_admin', 0)->count();
        $tong_loai_phong   = LoaiPhong::count();

        $tong_dat_phong    = \App\Models\DatPhong::count();
        $dat_cho_xac_nhan  = \App\Models\DatPhong::where('trang_thai', 'cho_xac_nhan')->count();
        $dat_da_xac_nhan   = \App\Models\DatPhong::where('trang_thai', 'da_xac_nhan')->count();
        $dat_da_huy        = \App\Models\DatPhong::where('trang_thai', 'da_huy')->count();
        $dat_hoan_thanh    = \App\Models\DatPhong::where('trang_thai', 'hoan_thanh')->count();

        return response()->json([
            'status' => true,
            'data'   => [
                'phong' => [
                    'tong'    => $tong_phong,
                    'con'     => $phong_con,
                    'het'     => $phong_het,
                ],
                'nguoi_dung' => [
                    'tong' => $tong_nguoi_dung,
                ],
                'loai_phong' => [
                    'tong' => $tong_loai_phong,
                ],
                'dat_phong' => [
                    'tong'            => $tong_dat_phong,
                    'cho_xac_nhan'    => $dat_cho_xac_nhan,
                    'da_xac_nhan'     => $dat_da_xac_nhan,
                    'da_huy'          => $dat_da_huy,
                    'hoan_thanh'      => $dat_hoan_thanh,
                ],
            ],
        ]);
    }

    // ============================================================
    //  HELPER
    // ============================================================

    private function isAdmin(): bool
    {
        $user = Auth::guard('sanctum')->user();
        return $user && (int) $user->is_admin === 1;
    }

    private function unauthorizedResponse()
    {
        return response()->json([
            'status'  => false,
            'message' => 'Không có quyền truy cập. Yêu cầu token admin hợp lệ.',
        ], 403);
    }
}
