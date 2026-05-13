<?php

namespace App\Http\Controllers;

use App\Events\SendMessageEvent;
use App\Models\LichSuChat;
use App\Models\LoaiPhong;
use App\Models\Phong;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    private $BOT_ID = 0;
    private $MAX_RETRIES = 2;
    private $RETRY_DELAY = 2;

    public function sendMessage(Request $request)
    {
        event(new SendMessageEvent($request->message, $request->id_gui));
        return response()->json([
            'status' => 'true',
        ]);
    }

    private function layThongTinLoaiPhong()
    {
        $cacheKey = 'chat_loai_phong_data';
        $cached = Cache::get($cacheKey);
        
        if ($cached) {
            return $cached;
        }

        $loai_phongs = LoaiPhong::where('tinh_trang', 1)->get();
        $thong_tin = "📋 DANH SÁCH LOẠI PHÒNG:\n\n";

        foreach ($loai_phongs as $phong) {
            $thong_tin .= sprintf(
                "🏨 %s\n   - Giường: %d\n   - Tối đa: %d người lớn, %d trẻ em\n\n",
                $phong->ten_loai_phong,
                $phong->so_luong_giuong,
                $phong->so_nguoi_lon,
                $phong->so_tre_em
            );
        }

        // Cache trong 30 phút
        Cache::put($cacheKey, $thong_tin, 1800);

        return $thong_tin;
    }

    private function layThongTinPhong()
    {
        $cacheKey = 'chat_phong_data';
        $cached = Cache::get($cacheKey);
        
        if ($cached) {
            return $cached;
        }

        $phongs = Phong::with('loaiPhong')->where('tinh_trang', 1)->get();
        $thong_tin = "📍 DANH SÁCH PHÒNG CÓ SẴN:\n\n";

        foreach ($phongs as $phong) {
            $thong_tin .= sprintf(
                "🚪 %s (%s)\n   - Giá: %s VNĐ/đêm\n   - Trạng thái: %s\n\n",
                $phong->ten_phong,
                $phong->loaiPhong->ten_loai_phong ?? 'N/A',
                number_format($phong->gia, 0, ',', '.'),
                $phong->tinh_trang == 1 ? 'Còn trống' : 'Đã đặt'
            );
        }

        // Cache trong 30 phút
        Cache::put($cacheKey, $thong_tin, 1800);

        return $thong_tin;
    }

    public function luuLichSuChat($nguoi_dung_id, $noi_dung, $la_bot = false)
    {
        return LichSuChat::create([
            'nguoi_gui' => $la_bot ? $this->BOT_ID : $nguoi_dung_id,
            'nguoi_nhan' => $la_bot ? $nguoi_dung_id : $this->BOT_ID,
            'noi_dung' => $noi_dung
        ]);
    }

    public function getLichSuChat()
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xem lịch sử chat',
                'history' => []
            ], 401);
        }

        $data = $this->layLichSuChat($user->id);
        return response()->json([
            'success' => true,
            'message' => 'Lấy lịch sử chat thành công',
            'history' => $data
        ]);
    }

    public function layLichSuChat($nguoi_dung_id)
    {
        return LichSuChat::where(function ($query) use ($nguoi_dung_id) {
            $query->where('nguoi_gui', $nguoi_dung_id)
                  ->where('nguoi_nhan', $this->BOT_ID);
        })
        ->orWhere(function ($query) use ($nguoi_dung_id) {
            $query->where('nguoi_gui', $this->BOT_ID)
                  ->where('nguoi_nhan', $nguoi_dung_id);
        })
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function($chat) {
            return [
                'role' => $chat->nguoi_gui === $this->BOT_ID ? 'assistant' : 'user',
                'content' => $chat->noi_dung
            ];
        })
        ->values()
        ->toArray();
    }

    /**
     * Fallback responses khi API chính lỗi
     */
    private function getFallbackResponse(string $userMessage): string
    {
        $message = strtolower(trim($userMessage));

        // Các câu hỏi thường gặp
        $fallbacks = [
            'phòng' => [
                'Chúng tôi có nhiều loại phòng từ Standard đến Suite. Bạn có thể xem chi tiết trong mục "Loại Phòng" hoặc liên hệ lễ tân để được tư vấn thêm! 🏨',
                'Hiện tại chúng tôi có các phòng đang trống. Bạn muốn tôi kiểm tra phòng cụ thể nào không? 🔍',
                'Tôi có thể giúp bạn tìm phòng phù hợp. Bạn cần phòng cho bao nhiêu người? 👥'
            ],
            'giá' => [
                'Giá phòng dao động từ 500.000đ đến 2.000.000đ/đêm tùy loại phòng. Bạn muốn biết giá cụ thể của phòng nào? 💰',
                'Mời bạn xem bảng giá chi tiết trong mục "Loại Phòng". Nếu cần hỗ trợ thêm, hãy liên hệ lễ tân nhé! 📋'
            ],
            'đặt' => [
                'Để đặt phòng, bạn có thể chọn phòng và nhấn "Đặt Ngay". Chúng tôi sẽ xác nhận qua SMS/Email trong vài phút! ✅',
                'Bạn có thể đặt phòng trực tiếp trên app. Nếu gặp khó khăn, hãy gọi hotline để được hỗ trợ! 📞'
            ],
            'hủy' => [
                'Bạn có thể hủy phòng trước 24h theo chính sách của chúng tôi. Vui lòng liên hệ lễ tân để được hỗ trợ! ⏰',
            ],
            'wifi' => [
                'Tất cả phòng đều có wifi miễn phí! Mật khẩu được cung cấp khi nhận phòng. 📶',
            ],
            'checkin' => [
                'Giờ check-in: 14:00. Giờ check-out: 12:00 trưa. Bạn cần hỗ trợ gì thêm không? 🕐',
            ],
            'liên hệ' => [
                'Bạn có thể liên hệ qua hotline: 0123-456-789 hoặc email: contact@dzhomestay.com. Chúng tôi luôn sẵn sàng hỗ trợ! 📞',
            ],
        ];

        // Tìm fallback phù hợp
        foreach ($fallbacks as $keyword => $responses) {
            if (str_contains($message, $keyword)) {
                return $responses[array_rand($responses)];
            }
        }

        // Default fallback
        return 'Xin lỗi, hệ thống AI đang bận. Bạn có thể liên hệ lễ tân qua hotline hoặc email để được hỗ trợ ngay! 🙏';
    }

    /**
     * Gọi Gemini API với retry
     */
    private function callGeminiAPI(Client $client, string $url, array $payload): ?array
    {
        for ($attempt = 0; $attempt <= $this->MAX_RETRIES; $attempt++) {
            try {
                $response = $client->post($url, [
                    'json' => $payload,
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ]
                ]);

                $body = json_decode($response->getBody(), true);

                // Kiểm tra response có lỗi từ Google không
                if (isset($body['error'])) {
                    $errorCode = $body['error']['code'] ?? 0;
                    
                    // 429 = Quota exceeded - retry
                    if ($errorCode === 429 && $attempt < $this->MAX_RETRIES) {
                        sleep($this->RETRY_DELAY);
                        continue;
                    }
                    
                    return ['error' => true, 'message' => $body['error']['message'] ?? 'Unknown error'];
                }

                // Kiểm tra có content không
                if (!isset($body['candidates'][0]['content']['parts'][0]['text'])) {
                    return ['error' => true, 'message' => 'No content in response'];
                }

                return [
                    'error' => false,
                    'text' => trim($body['candidates'][0]['content']['parts'][0]['text'])
                ];

            } catch (ClientException $e) {
                $statusCode = $e->getResponse()->getStatusCode();
                
                // 429 = Rate limit, retry
                if ($statusCode === 429 && $attempt < $this->MAX_RETRIES) {
                    sleep($this->RETRY_DELAY);
                    continue;
                }

                return ['error' => true, 'message' => $e->getMessage()];

            } catch (\Throwable $e) {
                return ['error' => true, 'message' => $e->getMessage()];
            }
        }

        return null; // Đã retry hết, vẫn lỗi
    }

    public function tuVanAi(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500', // Giảm max length
        ]);

        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để chat với AI',
            ], 401);
        }

        // Debounce - không cho spam
        $debounceKey = 'chat_debounce_' . $user->id;
        if (Cache::has($debounceKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng chờ vài giây trước khi gửi tin nhắn tiếp theo.',
                'is_debounce' => true,
            ], 429);
        }
        Cache::put($debounceKey, true, 5); // 5 giây debounce

        $api_key = env('API_KEY_GEMINI');
        if (!$api_key) {
            $fallback = $this->getFallbackResponse($request->message);
            $this->luuLichSuChat($user->id, $request->message);
            $this->luuLichSuChat($user->id, $fallback, true);
            
            return response()->json([
                'success' => true,
                'message' => 'Tư vấn thành công (fallback)',
                'data' => $fallback,
                'history' => $this->layLichSuChat($user->id),
                'is_fallback' => true,
            ]);
        }

        $client = new Client([
            'timeout' => 25.0, // Giảm timeout
        ]);

        $thong_tin_loai_phong = $this->layThongTinLoaiPhong();
        $thong_tin_phong = $this->layThongTinPhong();

        // Lưu tin nhắn user
        $this->luuLichSuChat($user->id, $request->message);

        $prompt = <<<PROMPT
Bạn là chuyên viên tư vấn homestay tên **DZHOME AI**, thân thiện và chuyên nghiệp.

🎯 NHIỆM VỤ:
- Tư vấn về đặt phòng, dịch vụ lưu trú
- Trả lời câu hỏi về phòng, giá cả, tiện ích
- Hướng dẫn đặt phòng nhanh chóng

📋 THÔNG TIN LOẠI PHÒNG:
$thong_tin_loai_phong

📍 THÔNG TIN PHÒNG CỤ THỂ:
$thong_tin_phong

⚠️ LƯU Ý:
- Trả lời NGẮN GỌN, DỄ HIỂU (tối đa 3-4 câu)
- Dùng emoji để trang trí câu trả lời
- Nếu câu hỏi không liên quan → lịch sự từ chối và gợi ý chủ đề liên quan
- Không bịa thông tin, chỉ dùng dữ liệu có sẵn

Hãy trả lời ngay!
PROMPT;

        $full_prompt = $prompt . "\n\n👤 Khách hỏi: " . $request->message;

        try {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

            $payload = [
                'contents' => [[
                    'parts' => [['text' => $full_prompt]]
                ]],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 300, // Giảm tokens để tiết kiệm quota
                ]
            ];

            // Gọi API với retry
            $result = $this->callGeminiAPI($client, $url, $payload);

            if ($result && !$result['error']) {
                $ket_qua = $result['text'];
                
                $this->luuLichSuChat($user->id, $ket_qua, true);
                $lich_su_chat = $this->layLichSuChat($user->id);

                return response()->json([
                    'success' => true,
                    'message' => 'Tư vấn thành công',
                    'data' => $ket_qua,
                    'history' => $lich_su_chat,
                ]);
            }

            // API lỗi sau retry → dùng fallback
            $fallback = $this->getFallbackResponse($request->message);
            $this->luuLichSuChat($user->id, $fallback, true);
            
            return response()->json([
                'success' => true,
                'message' => 'Hệ thống đang bận, đã tư vấn cơ bản',
                'data' => $fallback,
                'history' => $this->layLichSuChat($user->id),
                'is_fallback' => true,
                'fallback_reason' => $result['message'] ?? 'API error',
            ]);

        } catch (\Throwable $e) {
            // Exception → fallback
            $fallback = $this->getFallbackResponse($request->message);
            
            try {
                $this->luuLichSuChat($user->id, $fallback, true);
            } catch (\Throwable $e2) {
                // Lỗi cả DB → ignore
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Hệ thống đang bận, vui lòng thử lại sau',
                'data' => $fallback,
                'history' => $this->layLichSuChat($user->id),
                'is_fallback' => true,
                'error' => config('app.debug') ? $e->getMessage() : null,
            ]);
        }
    }
}
