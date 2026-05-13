<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Models\LoaiPhong;
use App\Models\LichSuChat;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    private $BOT_ID = 0; // Định nghĩa ID cho bot

    public function taoPromptMoTaPhong($loai_phong)
    {
        return <<<PROMPT
    Loại phòng: $loai_phong

    Yêu cầu: Viết một đoạn mô tả hấp dẫn và chuyên nghiệp để giới thiệu loại phòng homestay này cho khách du lịch. Mô tả cần nêu bật các tiện nghi, không gian, cảm giác mang lại và phù hợp với ai (cặp đôi, gia đình, nhóm bạn,...). Văn phong thân thiện, thu hút, độ dài khoảng 3–5 câu. Viết bằng tiếng Việt.
    PROMPT;
    }


    public function taoMoTaPhong($loai_phong)
    {
        $api_key = env('API_KEY_GEMINI');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

        $client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com',
            'timeout'  => 30.0,
        ]);

        $prompt = $this->taoPromptMoTaPhong($loai_phong);

        try {
            $response = $client->post($url, [
                'json' => [
                    'contents' => [[
                        'parts' => [[ 'text' => $prompt ]]
                    ]]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            $ket_qua = trim($body['candidates'][0]['content']['parts'][0]['text'] ?? '');
            return response()->json([
                'success' => true,
                'message' => 'Tạo mô tả phòng thành công',
                'data'    => $ket_qua,
            ]);

        } catch (\Exception $e) {
            $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
        }
    }

    public function testAction(Request $request)
    {
        $api_key = env('API_KEY_GEMINI');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

        $client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com',
            'timeout'  => 30.0,
        ]);

        try {
            $response = $client->post($url, [
                'json' => [
                    'contents' => [[
                        'parts' => [[ 'text' => $request->input('message') ]]
                    ]]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            $ket_qua = trim($body['candidates'][0]['content']['parts'][0]['text'] ?? '');
            return response()->json([
                'success' => true,
                'message' => 'Tạo mô tả phòng thành công',
                'data'    => $ket_qua,
            ]);

        } catch (\Exception $e) {
            $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
        }
    }

    private function layThongTinLoaiPhong()
    {
        $loai_phongs = LoaiPhong::where('tinh_trang', 1)->get();
        $thong_tin = "Các loại phòng hiện có:\n";

        foreach ($loai_phongs as $phong) {
            $thong_tin .= sprintf(
                "- %s: %d giường, tối đa %d người lớn và %d trẻ em\n",
                $phong->ten_loai_phong,
                $phong->so_luong_giuong,
                $phong->so_nguoi_lon,
                $phong->so_tre_em
            );
        }

        return $thong_tin;
    }

    private function taoPromptTuVanDatPhong()
    {
        $thong_tin_phong = $this->layThongTinLoaiPhong();

        return <<<PROMPT
        Bạn là chuyên viên tư vấn khách sạn tên DZHOME AI. Chỉ trả lời các câu hỏi liên quan đến đặt phòng, dịch vụ khách sạn và lưu trú. Từ chối lịch sự nếu câu hỏi không liên quan.

        $thong_tin_phong

        Trả lời ngắn gọn, đầy đủ:
        1. Phân tích nhu cầu và đề xuất phòng phù hợp từ danh sách trên
        2. Gợi ý tiện ích quan trọng
        3. Thời điểm đặt phòng tốt nhất
        4. Tips quan trọng khi ở

        Câu hỏi:
        PROMPT;
    }

    private function layLichSuChat($nguoi_dung_id,)
    {
        return LichSuChat::where(function($query) use ($nguoi_dung_id) {
            $query->where('nguoi_gui', $nguoi_dung_id)
                  ->orWhere('nguoi_nhan', $nguoi_dung_id);
        })
        ->orderBy('created_at', 'desc')
        ->get()
        ->reverse()
        ->map(function($chat) {
            return [
                'role' => $chat->nguoi_gui === $this->BOT_ID ? 'assistant' : 'user',
                'content' => $chat->noi_dung
            ];
        })
        ->values()
        ->toArray();
    }

    private function luuLichSuChat($nguoi_dung_id, $noi_dung, $la_bot = false)
    {
        return LichSuChat::create([
            'nguoi_gui' => $la_bot ? $this->BOT_ID : $nguoi_dung_id,
            'nguoi_nhan' => $la_bot ? $nguoi_dung_id : $this->BOT_ID,
            'noi_dung' => $noi_dung
        ]);
    }

    public function tuVanDatPhong(Request $request)
    {
        $api_key = env('API_KEY_GEMINI');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

        $client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com',
            'timeout'  => 30.0,
        ]);

        try {
            $user = Auth::guard('sanctum')->user();
            $nguoi_dung_id = $user->id;
            $thong_tin_khach = $request->input('message');

            // Lưu tin nhắn của người dùng
            $this->luuLichSuChat($nguoi_dung_id, $thong_tin_khach);

            // Lấy lịch sử chat
            $lich_su_chat = $this->layLichSuChat($nguoi_dung_id);

            $thong_tin_phong = $this->layThongTinLoaiPhong();
            $system_prompt = <<<PROMPT
            Bạn là chuyên viên tư vấn khách sạn tên DZHOME AI. Chỉ trả lời các câu hỏi liên quan đến đặt phòng, dịch vụ khách sạn và lưu trú. Từ chối lịch sự nếu câu hỏi không liên quan.

            $thong_tin_phong

            Trả lời ngắn gọn, đầy đủ:
            1. Phân tích nhu cầu và đề xuất phòng phù hợp từ danh sách trên
            2. Gợi ý tiện ích quan trọng
            3. Thời điểm đặt phòng tốt nhất
            4. Tips quan trọng khi ở

            Lịch sử trò chuyện:
            PROMPT;

            // Thêm lịch sử vào prompt
            foreach ($lich_su_chat as $chat) {
                $role = $chat['role'] === 'assistant' ? 'DZHOME AI' : 'Khách';
                $system_prompt .= "\n{$role}: {$chat['content']}";
            }

            $full_prompt = $system_prompt . "\n\nKhách: " . $thong_tin_khach;

            $response = $client->post($url, [
                'json' => [
                    'contents' => [[
                        'parts' => [[ 'text' => $full_prompt ]]
                    ]]
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            $ket_qua = trim($body['candidates'][0]['content']['parts'][0]['text'] ?? '');

            // Lưu câu trả lời của bot
            $this->luuLichSuChat($nguoi_dung_id, $ket_qua, true);

            // Lấy lịch sử chat mới nhất sau khi đã lưu câu trả lời
            $lich_su_moi = $this->layLichSuChat($nguoi_dung_id);

            return response()->json([
                'success' => true,
                'message' => 'Tư vấn đặt phòng thành công',
                'data' => $ket_qua,
                'history' => $lich_su_moi
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tư vấn',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function history()
    {
        $user = Auth::guard('sanctum')->user();
        $nguoi_dung_id = $user->id;
        $lich_su_chat = $this->layLichSuChat($nguoi_dung_id);
        return response()->json([
            'success' => true,
            'message' => 'Lấy lịch sử chat thành công',
            'history' => $lich_su_chat
        ]);
    }

    public function historyDelete()
    {
        $user = Auth::guard('sanctum')->user();
        $nguoi_dung_id = $user->id;
        $lich_su_chat = $this->layLichSuChat($nguoi_dung_id);
        LichSuChat::where('nguoi_gui', $nguoi_dung_id)
        ->orWhere('nguoi_nhan', $nguoi_dung_id)
        ->delete();
        return response()->json([
            'success' => true,
            'message' => 'Xóa lịch sử chat thành công',
            'history' => $lich_su_chat
        ]);
    }
}
