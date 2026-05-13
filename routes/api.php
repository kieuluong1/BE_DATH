<?php

use App\Http\Controllers\BaiVietController;
use App\Http\Controllers\BanBeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MBController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\PhongController;
use App\Http\Controllers\TestController;
use PHPUnit\Event\Code\Test;
use App\Http\Controllers\AdminApiController;
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/transaction', [MBController::class, 'transaction']);

Route::post('/nguoi-dung/dang-ky', [NguoiDungController::class, 'dangKi']);
Route::post('/nguoi-dung/dang-nhap', [NguoiDungController::class, 'dangNhap']);
Route::post('/nguoi-dung/otp', [NguoiDungController::class, 'nhapOtp']);
Route::post('/nguoi-dung/login-web-qr', [NguoiDungController::class, 'loginQuetQr']);
Route::post('/nguoi-dung/get-uuid-token', [NguoiDungController::class, 'getUuidToken']);

Route::get('/check-token', [NguoiDungController::class, 'checkToken']);

Route::post('/nguoi-dung/dang-nhap-google', [NguoiDungController::class, 'dangNhapGoogle']);

Route::get('/tao-mo-ta-phong/{loai_phong}', [TestController::class, 'taoMoTaPhong']);
Route::get('/data-home', [HomeController::class, 'dataHome']);
Route::get('/all-phongs', [HomeController::class, 'getAllPhongs']);
Route::get('/loai-phong', [HomeController::class, 'dataLoaiPhong']);
Route::get('/data-detail-phong/{id}', [PhongController::class, 'getDataDetailPhong']);
Route::get('/tim-kiem-phong', [HomeController::class, 'timKiemPhong']);
Route::get('/phong/check-da-dat/{id}', [PhongController::class, 'checkPhongDaDat']);
Route::get('/phong/{id_phong}/reviews', [DanhGiaController::class, 'getDanhGiaTheoPhong']);
Route::post('/phong/reviews/store', [DanhGiaController::class, 'taoDanhGia']);
Route::get('/phong/reviews/history', [DanhGiaController::class, 'lichSuDanhGia']);
//Bài viết detail
Route::get('/bai-viet-detail/{id}', [BaiVietController::class, 'getBaiVietDetail']);
// Nguoi dung
Route::post('/nguoi-dung/yeu-thich', [NguoiDungController::class, 'yeuThichAction']);
Route::get('/nguoi-dung/yeu-thich', [NguoiDungController::class, 'getDataYeuThich']);
Route::post('/nguoi-dung/update', [NguoiDungController::class, 'nguoiDungUpdate']);
Route::post('/nguoi-dung/doi-mat-khau', [NguoiDungController::class, 'doiMatKhau']);
Route::post('/nguoi-dung/dang-xuat', [NguoiDungController::class, 'dangXuat']);
Route::post('/nguoi-dung/cap-nhat-avatar', [NguoiDungController::class, 'capNhatAvatar']);

// Bank Account Routes (yêu cầu đăng nhập)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/bank-accounts', [\App\Http\Controllers\BankAccountController::class, 'index']);
    Route::post('/bank-accounts', [\App\Http\Controllers\BankAccountController::class, 'store']);
    Route::put('/bank-accounts/{id}', [\App\Http\Controllers\BankAccountController::class, 'update']);
    Route::delete('/bank-accounts/{id}', [\App\Http\Controllers\BankAccountController::class, 'destroy']);
    Route::post('/bank-accounts/{id}/set-default', [\App\Http\Controllers\BankAccountController::class, 'setDefault']);
});

// Wallet Routes (yêu cầu đăng nhập)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/wallet', [\App\Http\Controllers\WalletController::class, 'index']);
    Route::get('/wallet/transactions', [\App\Http\Controllers\WalletController::class, 'transactions']);
    Route::post('/wallet/deposit', [\App\Http\Controllers\WalletController::class, 'deposit']);
    Route::post('/wallet/pay', [\App\Http\Controllers\WalletController::class, 'pay']);
    Route::post('/wallet/refund', [\App\Http\Controllers\WalletController::class, 'refund']);
});

// Notification Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount']);
    Route::post('/notifications/mark-read/{id}', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy']);
});
Route::post('/save-fcm-token', [\App\Http\Controllers\NotificationController::class, 'saveToken']);

Route::post('/phong/booking', [BookingController::class, 'bookingAction']);
Route::post('/dat-phong/store', [BookingController::class, 'datPhongAction']);
Route::post('/dat-phong/thanh-toan', [BookingController::class, 'thanhToanDatPhong']);
Route::post('/dat-phong/huy', [BookingController::class, 'huyDatPhong']);
Route::get('/dat-phong/history', [BookingController::class, 'getDataDatPhongHistory']);

Route::post('/send-message', [ChatController::class, 'sendMessage']);

Route::get('/nguoi-dung/ban-be', [BanBeController::class, 'getDataBanBe']);
Route::post('/nguoi-dung/ket-ban', [BanBeController::class, 'actionKetBan']);
Route::post('/nguoi-dung/chap-nhan-ket-ban', [BanBeController::class, 'actionChapNhanKetBan']);
Route::post('/nguoi-dung/huy-ket-ban', [BanBeController::class, 'actionHuyKetBan']);

Route::get('/nguoi-dung/chat/{id_ban_be}', [BanBeController::class, 'getDataChatBanBe']);
Route::post('/nguoi-dung/action-chat', [BanBeController::class, 'actionChatBanBe']);
Route::get('/nguoi-dung/list-message', [BanBeController::class, 'listMessageBanBe']);

Route::post('/tu-van-ai', [ChatController::class, 'tuVanAi']);
Route::get('/tu-van-ai/history', [ChatController::class, 'getLichSuChat']);
Route::post('/test', [TestController::class, 'testAction']);

//Admin API
Route::prefix('admin')->group(function () {
    // Xác thực
        Route::post('/dang-nhap', [AdminApiController::class, 'dangNhap']);
    // Các route yêu cầu token admin
        Route::middleware('auth:sanctum')->group(function () {
        Route::get('/thong-tin', [AdminApiController::class, 'thongTin']);
        Route::post('/dang-xuat', [AdminApiController::class, 'dangXuat']);
    // Quản lý phòng
        Route::get('/danh-sach-phong', [AdminApiController::class, 'danhSachPhong']);
        Route::get('/chi-tiet-phong/{id}', [AdminApiController::class, 'chiTietPhong']);
        Route::post('/tao-phong', [AdminApiController::class, 'taoPhong']);
        Route::post('/cap-nhat-phong/{id}', [AdminApiController::class, 'capNhatPhong']);
        Route::post('/xoa-phong/{id}', [AdminApiController::class, 'xoaPhong']);
        Route::post('/cap-nhat-tinh-trang-phong/{id}', [AdminApiController::class, 'capNhatTinhTrangPhong']);
    // Quản lý người dùng
        Route::get('/danh-sach-nguoi-dung', [AdminApiController::class, 'danhSachNguoiDung']);
        Route::post('/xoa-nguoi-dung/{id}', [AdminApiController::class, 'xoaNguoiDung']);
        Route::post('/cap-nhat-role-nguoi-dung/{id}', [AdminApiController::class, 'capNhatRoleNguoiDung']);
        Route::post('/khoa-nguoi-dung/{id}', [AdminApiController::class, 'khoaNguoiDung']);
        Route::post('/mo-khoa-nguoi-dung/{id}', [AdminApiController::class, 'moKhoaNguoiDung']);
    // Quản lý đặt phòng
        Route::get('/danh-sach-dat-phong', [AdminApiController::class, 'danhSachDatPhong']);
        Route::post('/cap-nhat-trang-thai-dat-phong/{id}', [AdminApiController::class, 'capNhatTrangThaiDatPhong']);
        Route::post('/xoa-dat-phong/{id}', [AdminApiController::class, 'xoaDatPhong']);
    // Quản lý đánh giá
        Route::get('/danh-sach-danh-gia', [AdminApiController::class, 'danhSachDanhGia']);
        Route::post('/xoa-danh-gia/{id}', [AdminApiController::class, 'xoaDanhGia']);
    // Thống kê dashboard
        Route::get('/thong-ke', [AdminApiController::class, 'thongKe']);
    });
});
