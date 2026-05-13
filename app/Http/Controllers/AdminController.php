<?php
/**
 * =============================================================
 * AdminController - Controller quản lý Admin (Web)
 * =============================================================
 * API/Web dùng để: Quản lý phòng, đặt phòng, đánh giá, người dùng
 * Ai gọi: Admin (web dashboard)
 * Lưu ý: Sử dụng session để xác thực admin (không dùng token)
 * =============================================================
 */

namespace App\Http\Controllers;

use App\Models\Phong;
use App\Models\NguoiDung;
use App\Models\LoaiPhong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // =============================================================
    // ADMIN: Trang đăng nhập
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Hiển thị form đăng nhập admin
     * =================================================================
     * Mô tả: Trả về view login của admin
     * Ai gọi: Admin mở /admin/login
     * =================================================================
     */
    public function loginForm()
    {
        return view('admin.login');
    }

    // =============================================================
    // ADMIN: Xử lý đăng nhập
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Xử lý đăng nhập admin
     * =================================================================
     * Mô tả: Kiểm tra email/password, lưu session nếu đúng
     * Input:
     *   - email: Email admin
     *   - password: Mật khẩu
     * Output: Chuyển hướng đến dashboard hoặc báo lỗi
     * Ai gọi: Form đăng nhập admin (submit)
     * =================================================================
     */
    public function loginAction(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Tìm user có email và is_admin = 1
        $admin = NguoiDung::where('email', $request->email)
            ->where('is_admin', 1)
            ->first();

        // Kiểm tra email tồn tại và password đúng
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Sai email hoặc mật khẩu admin.');
        }

        // Lưu session admin (id và tên)
        session([
            'admin_id' => $admin->id,
            'admin_name' => $admin->ho_ten,
        ]);

        // Chuyển hướng đến trang quản lý phòng
        return redirect('/admin/phongs');
    }

    // =============================================================
    // ADMIN: Kiểm tra đăng nhập (hàm nội bộ)
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Kiểm tra admin đã đăng nhập chưa
     * =================================================================
     * Mô tả: Kiểm tra session có admin_id không
     * Input: Không có
     * Output: null nếu đã đăng nhập, redirect đến login nếu chưa
     * Ai gọi: Các hàm khác trong controller
     * =================================================================
     */
    private function checkAuth()
    {
        if (!session('admin_id')) {
            return redirect('/admin/login');
        }
        return null;
    }

    // =============================================================
    // ADMIN: Danh sách phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Trang danh sách phòng
     * =================================================================
     * Mô tả: Hiển thị danh sách tất cả phòng, có tìm kiếm và lọc
     * Input:
     *   - q: Từ khóa tìm kiếm (tên phòng)
     *   - status: Lọc theo tình trạng (0 = hết, 1 = còn)
     * Output: View danh sách phòng
     * Ai gọi: Admin vào /admin/phongs
     * =================================================================
     */
    public function phongIndex(Request $request)
    {
        // Kiểm tra đăng nhập
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Query lấy phòng + join loại phòng
        $query = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->orderBy('phongs.id', 'desc');

        // Lấy tham số tìm kiếm
        $keyword = trim((string) $request->get('q', ''));
        $status = $request->get('status', '');

        // Filter theo từ khóa (tên phòng)
        if ($keyword !== '') {
            $query->where('phongs.ten_phong', 'like', '%' . $keyword . '%');
        }

        // Filter theo tình trạng (0 hoặc 1)
        if ($status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $query->where('phongs.tinh_trang', (int) $status);
        }

        // Lấy danh sách
        $list_phong = $query->get();

        return view('admin.phongs', compact('list_phong', 'keyword', 'status'));
    }

    // =============================================================
    // ADMIN: Cập nhật tình trạng phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Cập nhật tình trạng (trống/đã đặt)
     * =================================================================
     * Mô tả: Thay đổi tình trạng phòng (tinh_trang)
     * Input:
     *   - tinh_trang: 0 = hết phòng, 1 = còn trống
     * Output: Quay lại trang danh sách với thông báo
     * Ai gọi: Admin bấm nút đổi tình trạng phòng
     * =================================================================
     */
    public function updateTinhTrangPhong(Request $request, $id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $request->validate([
            'tinh_trang' => 'required|in:0,1',
        ]);

        $phong = Phong::findOrFail($id);
        $phong->tinh_trang = (int) $request->tinh_trang;
        $phong->save();

        return back()->with('success', 'Cập nhật tình trạng phòng thành công.');
    }

    // =============================================================
    // ADMIN: Form thêm phòng mới
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Form thêm phòng
     * =================================================================
     * Mô tả: Hiển thị form tạo phòng mới
     * Input: Không có
     * Output: View form thêm phòng
     * Ai gọi: Admin bấm "Thêm phòng"
     * =================================================================
     */
    public function phongCreate()
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Lấy danh sách loại phòng để chọn
        $list_loai_phong = LoaiPhong::orderBy('id', 'asc')->get();
        return view('admin.phongs_create', compact('list_loai_phong'));
    }

    // =============================================================
    // ADMIN: Xử lý thêm phòng mới
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Xử lý tạo phòng mới
     * =================================================================
     * Mô tả: Tạo phòng mới với thông tin đầy đủ
     * Input:
     *   - ten_phong: Tên phòng
     *   - loai_phong_id: ID loại phòng
     *   - tinh_trang: Tình trạng (0/1)
     *   - dien_tich: Diện tích
     *   - gia_phong: Giá phòng
     *   - gia_khuyen_mai: Giá khuyến mãi (optional)
     *   - hinh_anh_file: File ảnh upload (optional)
     *   - hinh_anh: URL ảnh (optional)
     *   - mo_ta: Mô tả phòng
     * Output: Chuyển hướng đến danh sách phòng
     * Ai gọi: Form thêm phòng (submit)
     * =================================================================
     */
    public function phongStore(Request $request)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Validate dữ liệu
        $request->validate([
            'ten_phong' => 'required|string|max:255',
            'loai_phong_id' => 'required|integer|exists:loai_phongs,id',
            'tinh_trang' => 'required|in:0,1',
            'dien_tich' => 'nullable|numeric|min:0',
            'dich_vu' => 'nullable|string',
            'vi_tri' => 'nullable|integer|min:0',
            'hinh_anh_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hinh_anh' => 'nullable|string|max:1000',
            'mo_ta' => 'nullable|string',
            'gia_phong' => 'required|numeric|min:0',
            'gia_khuyen_mai' => 'nullable|numeric|min:0',
        ]);

        // Xử lý hình ảnh: ưu tiên file upload, không thì dùng URL
        $hinhAnh = null;
        if ($request->hasFile('hinh_anh_file') && $request->file('hinh_anh_file')->isValid()) {
            // Upload file mới
            $file = $request->file('hinh_anh_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/uploads/phongs', $filename);
            $hinhAnh = '/storage/uploads/phongs/' . $filename;
        } elseif ($request->filled('hinh_anh')) {
            // Dùng URL có sẵn
            $hinhAnh = $request->hinh_anh;
        }

        // Tạo phòng mới
        Phong::create([
            'ten_phong' => $request->ten_phong,
            'loai_phong_id' => $request->loai_phong_id,
            'tinh_trang' => (int) $request->tinh_trang,
            'dien_tich' => $request->dien_tich ?? 0,
            'dich_vu' => $request->dich_vu,
            'vi_tri' => $request->vi_tri,
            'hinh_anh' => $hinhAnh,
            'mo_ta' => $request->mo_ta,
            'gia_phong' => $request->gia_phong,
            'gia_khuyen_mai' => $request->gia_khuyen_mai,
        ]);

        return redirect('/admin/phongs')->with('success', 'Thêm mới phòng thành công.');
    }

    // =============================================================
    // ADMIN: Form sửa phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Form sửa phòng
     * =================================================================
     * Mô tả: Hiển thị form chỉnh sửa phòng
     * Input: ID phòng (URL param)
     * Output: View form sửa phòng
     * Ai gọi: Admin bấm "Sửa" phòng
     * =================================================================
     */
    public function phongEdit($id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $phong = Phong::findOrFail($id);
        $list_loai_phong = LoaiPhong::orderBy('id', 'asc')->get();
        return view('admin.phongs_edit', compact('phong', 'list_loai_phong'));
    }

    // =============================================================
    // ADMIN: Xử lý cập nhật phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Xử lý cập nhật phòng
     * =================================================================
     * Mô tả: Cập nhật thông tin phòng
     * Input: Các trường như phongStore + ID phòng
     * Output: Chuyển hướng đến danh sách phòng
     * Ai gọi: Form sửa phòng (submit)
     * =================================================================
     */
    public function phongUpdate(Request $request, $id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Validate
        $request->validate([
            'ten_phong'      => 'required|string|max:255',
            'loai_phong_id'  => 'required|integer|exists:loai_phongs,id',
            'tinh_trang'     => 'required|in:0,1',
            'dien_tich'      => 'nullable|numeric|min:0',
            'dich_vu'        => 'nullable|string',
            'vi_tri'         => 'nullable|integer|min:0',
            'hinh_anh_file'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hinh_anh'       => 'nullable|string|max:1000',
            'mo_ta'          => 'nullable|string',
            'gia_phong'      => 'required|numeric|min:0',
            'gia_khuyen_mai' => 'nullable|numeric|min:0',
        ]);

        $phong = Phong::findOrFail($id);

        // Xử lý hình ảnh: giữ ảnh cũ, update nếu có ảnh mới
        $hinhAnh = $phong->hinh_anh;
        if ($request->hasFile('hinh_anh_file') && $request->file('hinh_anh_file')->isValid()) {
            $file = $request->file('hinh_anh_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/uploads/phongs', $filename);
            $hinhAnh = '/storage/uploads/phongs/' . $filename;
        } elseif ($request->filled('hinh_anh')) {
            $hinhAnh = $request->hinh_anh;
        }

        // Cập nhật thông tin phòng
        $phong->update([
            'ten_phong'      => $request->ten_phong,
            'loai_phong_id'  => $request->loai_phong_id,
            'tinh_trang'     => (int) $request->tinh_trang,
            'dien_tich'      => $request->dien_tich ?? 0,
            'dich_vu'        => $request->dich_vu,
            'vi_tri'         => $request->vi_tri,
            'hinh_anh'       => $hinhAnh,
            'mo_ta'          => $request->mo_ta,
            'gia_phong'      => $request->gia_phong,
            'gia_khuyen_mai' => $request->gia_khuyen_mai,
        ]);

        return redirect('/admin/phongs')->with('success', 'Cập nhật phòng thành công.');
    }

    // =============================================================
    // ADMIN: Xóa phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Xóa phòng
     * =================================================================
     * Mô tả: Xóa một phòng khỏi hệ thống
     * Input: ID phòng (URL param)
     * Output: Chuyển hướng đến danh sách phòng
     * Ai gọi: Admin bấm "Xóa" phòng
     * =================================================================
     */
    public function phongDelete($id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $phong = Phong::findOrFail($id);
        $phong->delete();

        return redirect('/admin/phongs')->with('success', 'Đã xóa phòng thành công.');
    }

    // =============================================================
    // ADMIN: Đăng xuất
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Đăng xuất admin
     * =================================================================
     * Mô tả: Xóa session admin, chuyển về trang login
     * Input: Không có
     * Output: Chuyển hướng đến trang login
     * Ai gọi: Admin bấm nút "Đăng xuất"
     * =================================================================
     */
    public function logout()
    {
        session()->forget(['admin_id', 'admin_name']);
        return redirect('/admin/login');
    }

    // =============================================================
    // ADMIN: Danh sách đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Trang danh sách đặt phòng
     * =================================================================
     * Mô tả: Hiển thị tất cả đơn đặt phòng, lọc theo trạng thái
     * Input:
     *   - status: Lọc theo trạng thái (da_huy, da_thanh_toan, da_dat_coc, cho_xac_nhan)
     * Output: View danh sách đặt phòng
     * Ai gọi: Admin vào /admin/bookings
     * =================================================================
     */
    public function bookingIndex(Request $request)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Lấy tất cả đơn đặt phòng + eager load thông tin phòng và khách hàng
        $list = \App\Models\DatPhong::with(['chiTietDatPhong.phong', 'khachHang'])
            ->orderBy('id', 'desc')
            ->get();

        // Filter status bằng PHP (vì không có column trang_thai)
        $status = trim((string) $request->get('status', ''));
        if ($status !== '') {
            $list = $list->filter(function ($item) use ($status) {
                return $this->getBookingStatus($item) === $status;
            })->values();
        }

        // Format ngày cho hiển thị
        foreach ($list as $item) {
            $chiTiet = $item->chiTietDatPhong->first();
            if ($chiTiet) {
                $item->ngay_den = \Carbon\Carbon::parse($chiTiet->ngay_den)->format('d/m/Y');
                $item->ngay_di = \Carbon\Carbon::parse($chiTiet->ngay_di)->format('d/m/Y');
            }
        }

        return view('admin.bookings', compact('list', 'status'));
    }

    // =============================================================
    // ADMIN: Xác định trạng thái đặt phòng (hàm nội bộ)
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Xác định trạng thái booking
     * =================================================================
     */
    private function getBookingStatus($item)
    {
        // Trả về trạng thái hiện tại từ trang_thai
        return $item->trang_thai ?? \App\Models\DatPhong::STATUS_PENDING_PAYMENT;
    }

    // =============================================================
    // ADMIN: Danh sách đánh giá
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Trang danh sách đánh giá
     * =================================================================
     * Mô tả: Hiển thị tất cả đánh giá, lọc theo số sao
     * Input:
     *   - rating: Lọc theo số sao (1-5)
     * Output: View danh sách đánh giá
     * Ai gọi: Admin vào /admin/reviews
     * =================================================================
     */
    public function reviewIndex(Request $request)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Query lấy đánh giá + join thông tin user và phòng
        $query = \App\Models\DanhGia::with('phong')
            ->join('nguoi_dungs', 'danh_gias.id_nguoi_dung', 'nguoi_dungs.id')
            ->select(
                'danh_gias.*',
                'nguoi_dungs.ho_ten as ten_nguoi_dung',
                'nguoi_dungs.email as email_nguoi_dung',
                'nguoi_dungs.anh_dai_dien as avatar_nguoi_dung'
            )
            ->orderBy('danh_gias.id', 'desc');

        // Filter theo số sao
        $rating = trim((string) $request->get('rating', ''));
        if ($rating !== '' && in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('danh_gias.so_sao', (int) $rating);
        }

        $list = $query->get();

        // Format ngày đánh giá
        foreach ($list as $item) {
            $item->ngay_danh_gia = \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i');
        }

        return view('admin.reviews', compact('list', 'rating'));
    }

    // =============================================================
    // ADMIN: Danh sách người dùng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Trang danh sách người dùng
     * =================================================================
     * Mô tả: Hiển thị danh sách user (không phải admin), có tìm kiếm
     * Input:
     *   - q: Từ khóa tìm kiếm (tên, email, SĐT)
     * Output: View danh sách người dùng
     * Ai gọi: Admin vào /admin/users
     * =================================================================
     */
    public function userIndex(Request $request)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        // Chỉ lấy user thường (is_admin = 0)
        $query = NguoiDung::where('is_admin', 0)->orderBy('id', 'desc');

        // Tìm kiếm theo tên, email, SĐT
        $keyword = trim((string) $request->get('q', ''));
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('ho_ten', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%')
                  ->orWhere('so_dien_thoai', 'like', '%' . $keyword . '%');
            });
        }

        $list = $query->get();

        return view('admin.users', compact('list', 'keyword'));
    }

    // =============================================================
    // ADMIN: Cập nhật trạng thái đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Cập nhật trạng thái đặt phòng
     * =================================================================
     * Mô tả: Admin xác nhận/hủy đặt phòng
     * Input:
     *   - trang_thai: da_xac_nhan, da_huy, da_thanh_toan
     * Output: Chuyển hướng đến danh sách đặt phòng
     * Ai gọi: Admin bấm nút xác nhận/hủy trong booking
     * Xử lý:
     *   - da_huy: Hủy đơn, mở lại phòng
     *   - da_thanh_toan: Đánh dấu đã thanh toán đầy đủ
     *   - da_xac_nhan: Xác nhận đặt cọc
     * =================================================================
     */
    public function capNhatTrangThaiDatPhong(Request $request, $id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $request->validate([
            'trang_thai' => 'required|in:pending_payment,deposit_paid,fully_paid,confirmed,cancelled',
        ]);

        $datPhong = \App\Models\DatPhong::find($id);
        if (!$datPhong) {
            return redirect('/admin/bookings')->with('error', 'Không tìm thấy đơn đặt phòng.');
        }

        $user = NguoiDung::find(session('admin_id'));
        $trangThaiCu = $datPhong->trang_thai;

        // Xử lý theo trạng thái yêu cầu
        switch ($request->trang_thai) {
            case 'cancelled':
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_CANCELLED;
                $datPhong->da_huy = 1;
                $this->moLaiPhong($id);
                break;
                
            case 'deposit_paid':
                // Xác nhận đặt cọc thành công (30%)
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_DEPOSIT_PAID;
                $datPhong->da_huy = 0;
                // Set số tiền đã thanh toán = 30% nếu chưa có
                if (empty($datPhong->so_tien_da_thanh_toan)) {
                    $datPhong->so_tien_da_thanh_toan = $datPhong->thanh_tien * 0.3;
                }
                break;
                
            case 'fully_paid':
                // Xác nhận thanh toán đầy đủ (100%)
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_FULLY_PAID;
                $datPhong->da_huy = 0;
                $datPhong->so_tien_da_thanh_toan = $datPhong->thanh_tien;
                // Nếu chưa có phương thức, set mặc định
                if (empty($datPhong->phuong_thuc_thanh_toan)) {
                    $datPhong->phuong_thuc_thanh_toan = 'qr';
                }
                break;
                
            case 'confirmed':
                // Xác nhận đơn (đã nhận phòng)
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_CONFIRMED;
                $datPhong->da_huy = 0;
                break;
                
            case 'pending_payment':
                // Quay về trạng thái chờ thanh toán
                $datPhong->trang_thai = \App\Models\DatPhong::STATUS_PENDING_PAYMENT;
                $datPhong->da_huy = 0;
                break;
        }
        $datPhong->save();

        // Lưu lịch sử cập nhật
        \App\Models\LichSuDatPhong::create([
            'id_dat_phong' => $datPhong->id,
            'id_nguoi_dung' => $user ? $user->id : null,
            'trang_thai' => $request->trang_thai,
            'ghi_chu' => "Admin đổi trạng thái: {$trangThaiCu} → {$request->trang_thai}",
        ]);

        return redirect('/admin/bookings?v=' . time())->with('success', 'Cập nhật trạng thái thành công.');
    }

    // =============================================================
    // ADMIN: Xóa đặt phòng
    // =============================================================
    
    /**
     * =================================================================
     * WEB: Xóa đơn đặt phòng
     * =================================================================
     * Mô tả: Xóa đơn đặt phòng và các dữ liệu liên quan,
     *         mở lại các phòng đã đặt
     * Input: ID đặt phòng (URL param)
     * Output: Chuyển hướng đến danh sách đặt phòng
     * Ai gọi: Admin bấm "Xóa" đơn đặt phòng
     * =================================================================
     */
    public function xoaDatPhong($id)
    {
        $redirect = $this->checkAuth();
        if ($redirect) return $redirect;

        $datPhong = \App\Models\DatPhong::find($id);
        if (!$datPhong) {
            return redirect('/admin/bookings')->with('error', 'Không tìm thấy đơn đặt phòng.');
        }

        // Mở lại các phòng trong đơn
        $this->moLaiPhong($id);

        // Xóa chi tiết đặt phòng
        \App\Models\ChiTietDatPhong::where('id_dat_phong', $id)->delete();
        
        // Xóa lịch sử đặt phòng
        \App\Models\LichSuDatPhong::where('id_dat_phong', $id)->delete();
        
        // Xóa đơn đặt phòng
        $datPhong->delete();

        return redirect('/admin/bookings')->with('success', 'Đã xóa đơn đặt phòng.');
    }

    // =============================================================
    // Hàm nội bộ: Mở lại phòng khi hủy/xóa đơn
    // =============================================================
    
    /**
     * =================================================================
     * Hàm nội bộ: Mở lại tình trạng phòng
     * =================================================================
     * Mô tả: Khi hủy hoặc xóa đơn đặt phòng,
     *         cập nhật tình trạng các phòng thành "còn trống"
     * Input: ID đặt phòng
     * Output: Không có (cập nhật trực tiếp vào DB)
     * =================================================================
     */
    private function moLaiPhong($id_dat_phong)
    {
        // Lấy danh sách ID phòng trong đơn
        $list_phong_ids = \App\Models\ChiTietDatPhong::where('id_dat_phong', $id_dat_phong)
                                    ->pluck('id_phong')
                                    ->toArray();
        
        // Cập nhật tình trạng thành "còn trống" (tinh_trang = 1)
        if (count($list_phong_ids) > 0) {
            \App\Models\Phong::whereIn('id', $list_phong_ids)->update(['tinh_trang' => 1]);
        }
    }
}
