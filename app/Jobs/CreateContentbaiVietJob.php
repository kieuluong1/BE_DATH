<?php

namespace App\Jobs;

use App\Models\BaiViet;
use GuzzleHttp\Client;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateContentbaiVietJob implements ShouldQueue
{
    use Queueable;

    protected $ten_bai_viet;
    protected $id_bai_viet;

    public function __construct($ten_bai_viet, $id_bai_viet)
    {
        $this->ten_bai_viet = $ten_bai_viet;
        $this->id_bai_viet  = $id_bai_viet;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $noi_dung = $this->taoMoTaBaiViet($this->ten_bai_viet);
        BaiViet::where('id', $this->id_bai_viet)->update(['noi_dung' => $noi_dung]);
    }

    public function taoPromptNoiDungBaiViet($ten_bai_viet)
    {
        return <<<PROMPT
        Tiêu đề bài viết: $ten_bai_viet

        Yêu cầu: Viết một đoạn nội dung bài viết hấp dẫn và giàu cảm xúc, dài tối thiểu 10 câu, để giới thiệu, chia sẻ trải nghiệm hoặc thông tin liên quan đến tiêu đề trên. Bài viết cần có phong cách tự nhiên, thu hút người đọc, lồng ghép cảm nhận cá nhân hoặc thông tin hữu ích cho khách du lịch. Viết bằng tiếng Việt, văn phong truyền cảm, giàu hình ảnh gợi tả.
        PROMPT;
    }

    public function taoMoTaBaiViet($tieu_de)
    {
        $api_key = env('API_KEY_GEMINI');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

        $client = new Client([
            'base_uri' => 'https://generativelanguage.googleapis.com',
            'timeout'  => 30.0,
        ]);

        $prompt = $this->taoPromptNoiDungBaiViet($tieu_de);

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
            return $ket_qua;

        } catch (\Exception $e) {
            $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
        }
    }
}
