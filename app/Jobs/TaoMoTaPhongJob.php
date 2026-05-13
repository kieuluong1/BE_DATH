<?php

namespace App\Jobs;

use App\Models\Phong;
use GuzzleHttp\Client;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TaoMoTaPhongJob implements ShouldQueue
{
    use Queueable;

    protected $loai_phong;
    protected $id_phong;

    public function __construct($loai_phong, $id_phong)
    {
        $this->loai_phong   = $loai_phong;
        $this->id_phong     = $id_phong;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $mo_ta = $this->taoMoTaPhong($this->loai_phong);
        Phong::where('id', $this->id_phong)->update(['mo_ta' => $mo_ta]);
    }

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
            return $ket_qua;

        } catch (\Exception $e) {
            $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
        }
    }
}
