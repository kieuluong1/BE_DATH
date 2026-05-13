<?php

namespace Database\Seeders;

use App\Jobs\TaoMoTaPhongJob;
use App\Models\LoaiPhong;
use App\Models\Phong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('phongs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        $list_phong = [];

        $data_loai_phong = LoaiPhong::all();
        $list_hinh       = [
            'https://amdmodular.com/wp-content/uploads/2021/09/thiet-ke-phong-ngu-homestay-7-scaled.jpg',
            'https://storage.googleapis.com/digital-platform/hinh_anh_bat_mi_y_tuong_thiet_ke_homestay_doc_dao_hut_khach_so_4_0bc08e9a40/hinh_anh_bat_mi_y_tuong_thiet_ke_homestay_doc_dao_hut_khach_so_4_0bc08e9a40.jpg',
            'https://noithatmocstyle.vn/wp-content/uploads/2018/08/%C4%90%C6%B0a-phong-c%C3%A1ch-retro-v%C3%A0o-b%C3%A0i-tr%C3%AD-n%E1%BB%99i-th%E1%BA%A5t-ph%C3%B2ng-homestay.jpg',
            'https://noithattrevietnam.com/uploaded/2019/11/1%20%282%29.jpg',
            'https://changagoikhachsan.vn/wp-content/uploads/2021/01/trang-tri-rem-phong-cuoi.jpg'
        ];
        foreach ($data_loai_phong as $key => $value) {
            $so_luong_phong = rand(7, 10); // random số lượng phòng cho mỗi loại phòng
            $mo_ta_phong = $value->ten_loai_phong . ' phòng cách âm, đầy đủ tiện nghi, phù hợp cho nghỉ dưỡng và công tác.';

            for ($i=0; $i < $so_luong_phong; $i++) {
                $item = [
                    'ten_phong'         => $value->ten_loai_phong . ' ' . ($i + 1),
                    'loai_phong_id'     => $value->id,
                    'tinh_trang'        => 1,
                    'dien_tich'         => rand(30, 50),
                    'dich_vu'           => 'Wifi, Máy Lạnh, Máy Chiếu, TV thông minh, Loa bluetooth, Tắm Bồn, Giường Nệm, Tủ lạnh mini, Ấm Nước, Máy sấy tóc, Ghế lười, Gương toàn thân, Combo cá nhân, Ban công riêng',
                    'vi_tri'            => $key + 1,
                    'gia_phong'         => rand(500000, 1000000),
                    'gia_khuyen_mai'    => rand(300000, 800000),
                    'hinh_anh'          => $list_hinh[$key % count($list_hinh)],
                    'mo_ta'             => $mo_ta_phong,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
                array_push($list_phong, $item);
            }
        }

        DB::table('phongs')->insert($list_phong);

        $list_phong = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
                            ->select('phongs.id', 'loai_phongs.ten_loai_phong')
                            ->get();

        foreach ($list_phong as $phong) {
            TaoMoTaPhongJob::dispatch($phong->ten_loai_phong, $phong->id);
        }

    }

    // public function taoPromptMoTaPhong($loai_phong)
    // {
    //     return <<<PROMPT
    // Loại phòng: $loai_phong

    // Yêu cầu: Viết một đoạn mô tả hấp dẫn và chuyên nghiệp để giới thiệu loại phòng homestay này cho khách du lịch. Mô tả cần nêu bật các tiện nghi, không gian, cảm giác mang lại và phù hợp với ai (cặp đôi, gia đình, nhóm bạn,...). Văn phong thân thiện, thu hút, độ dài khoảng 3–5 câu. Viết bằng tiếng Việt.
    // PROMPT;
    // }

    // public function taoMoTaPhong($loai_phong)
    // {
    //     $api_key = env('API_KEY_GEMINI');
    //     $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

    //     $client = new Client([
    //         'base_uri' => 'https://generativelanguage.googleapis.com',
    //         'timeout'  => 30.0,
    //     ]);

    //     $prompt = $this->taoPromptMoTaPhong($loai_phong);

    //     try {
    //         $response = $client->post($url, [
    //             'json' => [
    //                 'contents' => [[
    //                     'parts' => [[ 'text' => $prompt ]]
    //                 ]]
    //             ],
    //             'headers' => [
    //                 'Content-Type' => 'application/json',
    //             ]
    //         ]);

    //         $body = json_decode($response->getBody(), true);
    //         $ket_qua = trim($body['candidates'][0]['content']['parts'][0]['text'] ?? '');
    //         return $ket_qua;

    //     } catch (\Exception $e) {
    //         $item['ket_qua'] = 'Lỗi: ' . $e->getMessage();
    //     }
    // }
}
