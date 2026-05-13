<?php

namespace App\Http\Controllers;

use App\Models\BaiViet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaiVietController extends Controller
{
    public function getBaiVietDetail($id)
    {
        $user = Auth::guard('sanctum')->user();

        $bai_viet = BaiViet::where('id', $id)->first();

        return response()->json([
            'status'    => true,
            'data'      => $bai_viet,
        ]);
    }
}
