<?php

namespace App\Http\Controllers;

use App\Models\DatPhong;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MBController extends Controller
{
    public function transaction()
    {
        $payload = [
            "USERNAME" => "THANHTRUONG2311",
            "PASSWORD" => "TruongCuaMaiLinh2809",
            "DAY_BEGIN"=> Carbon::now()->format("d/m/Y"),
            "DAY_END" => Carbon::now()->format("d/m/Y"),
            "NUMBER_MB" => "1910061030119"
        ];

        $client = New \GuzzleHttp\Client();
        $response = $client->request('POST', 'https://api-mb.dzmid.io.vn/api/transactions',
            [
                'json' => $payload
            ]
        );

        $data = json_decode($response->getBody(), true);
        $history = $data['data']['transactionHistoryList'];
        // dd($history);
        foreach ($history as $key => $value) {
            if(floatval($value['creditAmount']) > 0) {
                $text = $value['description'];
                preg_match('/DZHS\d+/', $text, $matches);
                if (!empty($matches)) {
                    $ma_dat_phong = $matches[0];
                    $so_tien = $value['creditAmount'];

                    $dat_phong = DatPhong::where('ma_dat_phong', $ma_dat_phong)
                                        ->where('thanh_toan', 0)
                                        ->where('thanh_tien', '<=', $so_tien)
                                        ->first();

                    if($dat_phong) {
                        $dat_phong->thanh_toan = 1;
                        $dat_phong->save();
                    }
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Success!',
        ]);
    }
}
