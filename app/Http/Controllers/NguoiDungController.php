<?php

namespace App\Http\Controllers;

use App\Http\Requests\DangKiNguoiDungrequest;
use App\Jobs\SendMailJob;
use App\Mail\SendOTPMail;
use App\Models\NguoiDung;
use App\Models\YeuThich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redis;

class NguoiDungController extends Controller
{

    public function homeIndex(){
        return view('home');
    }

    public function messageIndex(){
        return view('message');
    }

    public function dangKi(DangKiNguoiDungrequest $request)
    {
        NguoiDung::create(
            [
                'email'                 => $request->email,
                'password'              => bcrypt($request->password),
                'ho_ten'                => $request->ho_ten,
                'so_dien_thoai'         => $request->so_dien_thoai,
                'can_cuoc_cong_dan'     => $request->can_cuoc_cong_dan,
            ]
        );

        return response()->json([
            'status'    => true,
            'message'   => 'Đăng kí thành công',
        ]);
    }

    public function dangNhap(Request $request)
    {
        $check = Auth::guard('nguoi_dung')->attempt([
            'email'     => $request->email,
            'password'  => $request->password,
        ]);

        if ($check) { // Có tài khoản và đúng mật khẩu
            $user = Auth::guard('nguoi_dung')->user();
            if ($user->tinh_trang == 1) {
                // Chỗ ni sinh cái mã OTP để giử qua mail
                $opt = random_int(100000, 999999);

                SendMailJob::dispatch($request->email, $opt);

                NguoiDung::where('id', $user->id)->update([
                    'otp' => $opt
                ]);

                return response()->json([
                    'status'    => true,
                    'message'   => 'Vui lòng kiểm tra OTP ở email',
                ]);
            } else {
                return response()->json([
                    'status'    => false,
                    'message'   => 'Tài khoản đã bị khóa',
                ]);
            }
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'Tài khoản hoặc mật khẩu không đúng',
            ]);
        }
    }
    public function checkToken()
    {
        $user = Auth::guard('sanctum')->user();
        if ($user instanceof \App\Models\NguoiDung) {
            return response()->json([
                'status'    => true,
                'message'   => 'Đã đăng nhập',
                'user'      => $user,
            ]);
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'chưa đăng nhập',
            ]);
        }
    }

    public function dangNhapGoogle(Request $request)
    {
        // Kiểm tra thử thằng gmail ni đã có hay chưa
        $user = NguoiDung::where('email', $request->email)->first();
        if ($user) { // Đã đăng nhập google 1 lần rồi và chỉ return cái token thôi
            if ($user->tinh_trang == 1) {
                $token = $user->createToken('token')->plainTextToken;

                // Chỗ ni sinh cái mã OTP để giử qua mail
                $opt = random_int(100000, 999999);

                SendMailJob::dispatch($request->email, $opt);

                NguoiDung::where('id', $user->id)->update([
                    'otp' => $opt
                ]);

                return response()->json([
                    'status'    => true,
                    'message'   => 'Đăng nhập thành công',
                    'token'     => $token,
                    'user'      => $user,
                ]);
            } else {
                return response()->json([
                    'status'    => false,
                    'message'   => 'Tài khoản đã bị khóa',
                ]);
            }
        } else {
            $user = NguoiDung::create([
                'email'                 => $request->email,
                'password'              => bcrypt($request->password),
                'ho_ten'                => $request->ho_ten,
                'anh_dai_dien'          => $request->anh_dai_dien,
            ]);

            $token = $user->createToken('token')->plainTextToken;

            // Chỗ ni sinh cái mã OTP để giử qua mail
            $opt = random_int(100000, 999999);

            SendMailJob::dispatch($request->email, $opt);

            NguoiDung::where('id', $user->id)->update([
                'otp' => $opt
            ]);

            return response()->json([
                'status'    => true,
                'message'   => 'Vui lòng kiểm tra OTP ở email',
            ]);
        }
    }

    public function nhapOtp(Request $request)
    {
        $user = NguoiDung::where('email', $request->email)->first();

        if ($user && $user->otp == $request->otp) {
            $token = $user->createToken('token')->plainTextToken;
            return response()->json([
                'status'    => true,
                'message'   => 'Đăng nhập thành công',
                'token'     => $token,
                'user'      => $user,
            ]);
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'Đăng nhập thất bại',
            ]);
        }
    }

    public function yeuThichAction(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof \App\Models\NguoiDung) {
            $check = YeuThich::where('id_nguoi_dung', $user->id)
                ->where('id_phong', $request->id_phong)
                ->first();

            if (!$check) {
                YeuThich::create([
                    'id_nguoi_dung' => $user->id,
                    'id_phong'      => $request->id_phong,
                ]);
            } else {
                $check->delete();
            }

            return response()->json([
                'status'    => true,
                'message'   => 'Cập nhật yêu thích thành công',
            ]);
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'Chưa đăng nhập',
            ]);
        }
    }

    public function getDataYeuThich()
    {
        $user = Auth::guard('sanctum')->user();
        $yeuThich = YeuThich::where('id_nguoi_dung', $user->id)
            ->join('phongs', 'yeu_thichs.id_phong', 'phongs.id')
            ->join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->get();

        return response()->json([
            'data'      => $yeuThich,
        ]);
    }

    public function nguoiDungUpdate(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof \App\Models\NguoiDung) {
            NguoiDung::where('id', $user->id)->update([
                'ho_ten'                => $request->ho_ten,
                'so_dien_thoai'         => $request->so_dien_thoai,
                'can_cuoc_cong_dan'     => $request->can_cuoc_cong_dan,
                'dia_chi'               => $request->dia_chi,
                'anh_dai_dien'          => $request->anh_dai_dien,
            ]);

            $user_refresh = NguoiDung::where('id', $user->id)->first();

            return response()->json([
                'status'    => true,
                'message'   => 'Cập nhật thành công',
                'user'      => $user_refresh,
            ]);
        } else {
            return response()->json([
                'status'    => false,
                'message'   => 'Chưa đăng nhập',
            ]);
        }
    }

    public function doiMatKhau(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user || !($user instanceof \App\Models\NguoiDung)) {
            return response()->json([
                'status' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $request->validate([
            'mat_khau_cu' => 'required|string|min:6',
            'mat_khau_moi' => 'required|string|min:6',
        ]);

        if (!Hash::check($request->mat_khau_cu, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Mật khẩu cũ không đúng',
            ]);
        }

        NguoiDung::where('id', $user->id)->update([
            'password' => bcrypt($request->mat_khau_moi),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đổi mật khẩu thành công',
        ]);
    }

    public function capNhatAvatar(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user || !($user instanceof \App\Models\NguoiDung)) {
            return response()->json([
                'status' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $request->validate([
            'anh_dai_dien' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $file = $request->file('anh_dai_dien');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('public/uploads/avatars', $filename);

        // Tạo URL đầy đủ cho mobile
        $anhDaiDien = url('/storage/uploads/avatars/' . $filename);

        NguoiDung::where('id', $user->id)->update([
            'anh_dai_dien' => $anhDaiDien,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật avatar thành công',
            'anh_dai_dien' => $anhDaiDien,
        ]);
    }

    public function dangXuat(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user || !($user instanceof \App\Models\NguoiDung)) {
            return response()->json([
                'status' => false,
                'message' => 'Chưa đăng nhập',
            ], 401);
        }

        $token = $user->currentAccessToken();
        if ($token) {
            $token->delete();
        } else {
            $user->tokens()->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Đăng xuất thành công',
        ]);
    }

    public function loginQuetQr(Request $request)
    {
        $uuid = $request->uuid;
        $user = Auth::guard('sanctum')->user();

        $nguoi_dung = NguoiDung::where('id', $user->id)->update([
            'uuid_qr' => $uuid
        ]);

        return response()->json([
            'status'    => true,
            'message'   => 'Đăng nhập trên web thành công!',
        ]);

        // $token = $nguoi_dung->createToken('token')->plainTextToken;
    }

    public function getUuidToken(Request $request)
    {
        $uuid = $request->uuid;
        $user = NguoiDung::where('uuid_qr', $uuid)->first();

        if ($user) {
            $token = $user->createToken('token')->plainTextToken;
            return response()->json([
                'status'    => true,
                'message'   => 'Lấy token thành công!',
                'token'     => $token,
                'user'      => $user,
            ]);
        } else {
            return response()->json([
            'status'    => false,
            'message'   => 'UUID không hợp lệ',
        ]);
        }
    }
}
