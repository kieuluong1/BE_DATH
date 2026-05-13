<?php

namespace App\Http\Controllers;

use App\Events\ChatEvent;
use App\Models\BanBe;
use App\Models\LichSuChat;
use App\Models\NguoiDung;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use function Symfony\Component\VarDumper\Dumper\esc;

class BanBeController extends Controller
{
    public function getDataBanBe()
    {
        $user = Auth::guard('sanctum')->user();

        //Danh Sách lời mời kết bạn
        $data_loi_moi = BanBe::Where('nguoi_dung_2', $user->id) // mặc định người dùng 2 sẽ là người được nhận lời mời
                                    ->join('nguoi_dungs', 'nguoi_dungs.id', 'ban_bes.nguoi_dung_1')
                                    ->select('nguoi_dungs.*', 'ban_bes.id as ban_be_id', 'ban_bes.is_chap_nhan')
                                    ->get();

        $data_minh_moi_ho = BanBe::Where('nguoi_dung_1', $user->id) // mặc định người dùng 2 sẽ là người được nhận lời mời
                                    ->join('nguoi_dungs', 'nguoi_dungs.id', 'ban_bes.nguoi_dung_2')
                                    ->select('nguoi_dungs.*', 'ban_bes.id as ban_be_id', 'ban_bes.is_chap_nhan')
                                    ->get();
        // Lấy ra danh sách các nguoi dùng đã gửi lời mời cho mình và sẽ không hiện ở gợi ý kết bạn
        $list_id_loi_moi    = [];
        $list_id_loi_moi_2  = [];
        $list_id_ban_be_1   = [];
        $list_id_ban_be_2   = [];
        foreach ($data_loi_moi as $key => $value) {
            array_push($list_id_loi_moi, $value->id);
            if($value->is_chap_nhan == 1) {
                array_push($list_id_ban_be_1, $value->id);
            }
        }

        foreach ($data_minh_moi_ho as $key => $value) {
            array_push($list_id_loi_moi_2, $value->id);
            if($value->is_chap_nhan == 1) {
                array_push($list_id_ban_be_2, $value->id);
            }
        }
        $list_khong_where   = array_merge($list_id_loi_moi, $list_id_loi_moi_2);
        $list_ban_be        = array_merge($list_id_ban_be_1, $list_id_ban_be_2);
        // Lấy danh sách người dùng
        $data = NguoiDung::where('id', '<>', $user->id)
                        ->where('tinh_trang', 1)
                        ->whereNotIn('id', $list_khong_where)
                        ->get();

        $data_ban_be = NguoiDung::where('id', '<>', $user->id)
                        ->where('tinh_trang', 1)
                        ->whereIn('id', $list_ban_be)
                        ->get();


        return response()->json([
            'data_goi_y'    => $data,
            'data_loi_moi'  => $data_loi_moi,
            'data_ban_be'   => $data_ban_be,
            'id_nhan'       => $user->id,
        ]);
    }

    public function actionKetBan(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        // Kiểm tra xem minh đã gửi lời mời kết bạn với người dùng này hay chưa
        $ban_be = BanBe::where('nguoi_dung_1', $user->id)
                        ->where('nguoi_dung_2', $request->nguoi_dung_id)
                        ->first();

        // Kiểm tra xem người dùng đã kết bạn với mình hay chưa (ngược lại)
        $ban_be_2 = BanBe::where('nguoi_dung_1', $request->nguoi_dung_id)
                        ->where('nguoi_dung_2', $user->id)
                        ->first();

        if($ban_be || $ban_be_2) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn đã kết bạn với người dùng này rồi!'
            ]);
        } else {
            BanBe::create([
                'nguoi_dung_1' => $user->id,
                'nguoi_dung_2' => $request->nguoi_dung_id,
                'is_chap_nhan' => 0,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Đã gửi lời mời kết bạn thành công!'
            ]);
        }
    }

    public function actionChapNhanKetBan(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        // Bời vì chỉ có người dùng 2 mới được chấp nhận kết bạn vì người dùng 1 là người người gửi yêu cầu
        $ban_be = BanBe::where('id', $request->ban_be_id)
                        ->where('nguoi_dung_2', $user->id)
                        ->first();
        if($ban_be) {
            $ban_be->is_chap_nhan = 1;
            $ban_be->save();
            return response()->json([
                'status' => true,
                'message' => 'Đã chấp nhận kết bạn thành công!'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy lời mời kết bạn!'
            ]);
        }
    }

    public function actionHuyKetBan(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        // Mình là người gửi lời mời kết bạn
        $th1 = BanBe::where('nguoi_dung_1', $user->id)
                        ->where('nguoi_dung_2', $request->nguoi_dung_id)
                        ->where('is_chap_nhan', 1)
                        ->first();
        if($th1) {
            $th1->delete();
            return response()->json([
                'status' => true,
                'message' => 'Đã hủy kết bạn thành công!'
            ]);
        }

        // Mình là người nhận lời mời kết bạn
        $th1 = BanBe::where('nguoi_dung_2', $user->id)
                        ->where('nguoi_dung_1', $request->nguoi_dung_id)
                        ->where('is_chap_nhan', 1)
                        ->first();

        if($th1) {
            $th1->delete();
            return response()->json([
                'status' => true,
                'message' => 'Đã hủy kết bạn thành công!'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Không tìm thấy kết bạn nào!'
        ]);
    }

    public function getDataChatBanBe($id_ban_be)
    {
        $ban_be = NguoiDung::where('id', $id_ban_be)->first();
        $user   = Auth::guard('sanctum')->user();

        // Query đúng theo 2 chiều: (sender = current AND receiver = other) OR (sender = other AND receiver = current)
        $data = LichSuChat::where(function ($query) use ($user, $id_ban_be) {
                $query->where('nguoi_gui', $user->id)
                      ->where('nguoi_nhan', $id_ban_be);
            })
            ->orWhere(function ($query) use ($user, $id_ban_be) {
                $query->where('nguoi_gui', $id_ban_be)
                      ->where('nguoi_nhan', $user->id);
            })
            ->orderBy('created_at', 'asc')  // Sắp xếp theo thời gian
            ->get();

        if($ban_be) {
            return response()->json([
                'status' => true,
                'ban_be' => $ban_be,
                'data'   => $data,
                'id_nhan'=> $user->id,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy kết bạn nào!'
            ]);
        }
    }

    public function actionChatBanBe(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        $message = $request->message;
        $id_nguoi_nhan = $request->id_nguoi_nhan;
        $chat = LichSuChat::create([
            'nguoi_gui'     => $user->id,
            'nguoi_nhan'    => $id_nguoi_nhan,
            'noi_dung'      => $message,
        ]);

        event(new ChatEvent($message, $id_nguoi_nhan, $user->id));
        Log::info('Chat Ban Be', [
            'user_id' => $user->id,
            'message' => $message,
            'id_nguoi_nhan' => $id_nguoi_nhan,
        ]);
        return response()->json([
            'status' => true,
            'data'   => $chat
        ]);
    }

    public function listMessageBanBe()
    {
        $user = Auth::guard('sanctum')->user();

        // Lấy danh sách các người dùng đã gửi cho mình
        $data_minh_nhan = LichSuChat::where('nguoi_nhan', $user->id)
                          ->join('nguoi_dungs', 'nguoi_dungs.id', 'lich_su_chats.nguoi_gui')
                          ->select('nguoi_dungs.id', 'nguoi_dungs.ho_ten', 'nguoi_dungs.anh_dai_dien')
                          ->groupBy(
                            'nguoi_dungs.id', 'nguoi_dungs.ho_ten', 'nguoi_dungs.anh_dai_dien'
                          )->get();

        // Lấy danh sách các người dùng mà mình đã gửi tin nhắn
        $data_minh_gui = LichSuChat::where('nguoi_gui', $user->id)
                                    ->join('nguoi_dungs', 'nguoi_dungs.id', 'lich_su_chats.nguoi_nhan')
                                    ->select('nguoi_dungs.id', 'nguoi_dungs.ho_ten', 'nguoi_dungs.anh_dai_dien')
                                    ->groupBy(
                                        'nguoi_dungs.id', 'nguoi_dungs.ho_ten', 'nguoi_dungs.anh_dai_dien'
                                    )->get();

        // Gộp hai mảng lại và loại bỏ các bản ghi trùng lặp
        // $data = $data_minh_nhan->merge($data_minh_gui)->unique('id')->values();
        $data = $data_minh_nhan->merge($data_minh_gui);

        foreach ($data as $key => $value) {
            // Lấy ra tin nhắn mới nhất của từng người dùng
            $tin_cuoi_minh_gui = LichSuChat::where('nguoi_gui', $user->id)
                                            ->where('nguoi_nhan', $value->id)
                                            ->orderBy('id', 'desc')
                                            ->first();

            $tin_cuoi_minh_nhan = LichSuChat::where('nguoi_nhan', $user->id)
                                            ->where('nguoi_gui', $value->id)
                                            ->orderBy('id', 'desc')
                                            ->first();
            if ($tin_cuoi_minh_gui && $tin_cuoi_minh_nhan) {
                if($tin_cuoi_minh_gui->id > $tin_cuoi_minh_nhan->id) {
                    $value->message_cuoi = $tin_cuoi_minh_gui->noi_dung;
                    $value->is_minh_gui = true;
                    $value->time_send   = Carbon::parse($tin_cuoi_minh_gui->created_at)->format("H:i");
                    $value->id_tin_cuoi = $tin_cuoi_minh_gui->id;
                } else {
                    $value->message_cuoi = $tin_cuoi_minh_nhan->noi_dung;
                    $value->is_minh_gui = false;
                    $value->time_send   = Carbon::parse($tin_cuoi_minh_nhan->created_at)->format("H:i");
                    $value->id_tin_cuoi = $tin_cuoi_minh_nhan->id;
                }
            } else if ($tin_cuoi_minh_gui) {
                $value->message_cuoi = $tin_cuoi_minh_gui->noi_dung;
                $value->is_minh_gui = true;
                $value->time_send   = Carbon::parse($tin_cuoi_minh_gui->created_at)->format("H:i");
                $value->id_tin_cuoi = $tin_cuoi_minh_gui->id;
            } else if ($tin_cuoi_minh_nhan) {
                $value->message_cuoi = $tin_cuoi_minh_nhan->noi_dung;
                $value->is_minh_gui = false;
                $value->time_send   = Carbon::parse($tin_cuoi_minh_nhan->created_at)->format("H:i");
                $value->id_tin_cuoi = $tin_cuoi_minh_nhan->id;
            } else {
                $value->message_cuoi = '';
                $value->is_minh_gui = false;
                $value->id_tin_cuoi = 0;
            }
        }
        // Sắp xếp theo thời gian gửi tin nhắn mới nhất
        $data = $data->sortByDesc('id_tin_cuoi')->values();
        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }
}
