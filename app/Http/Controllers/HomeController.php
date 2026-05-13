<?php

namespace App\Http\Controllers;

use App\Models\BaiViet;
use App\Models\ChiTietDatPhong;
use App\Models\LoaiPhong;
use App\Models\Phong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function dataHome(Request $request)
    {
        $baseQuery = fn() => Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->where('phongs.tinh_trang', 1);

        // Phòng nổi bật: có giá khuyến mãi, random
        $phong_noi_bat = $baseQuery()
            ->where('phongs.gia_khuyen_mai', '>', 0)
            ->inRandomOrder()
            ->take(10)
            ->get();

        // Phòng đặt nhiều: join với chi_tiet_dat_phongs, đếm lượt đặt
        $phong_dat_nhieu = $baseQuery()
            ->leftJoin('chi_tiet_dat_phongs', 'chi_tiet_dat_phongs.id_phong', 'phongs.id')
            ->groupBy(
                'phongs.id',
                'phongs.ten_phong',
                'phongs.loai_phong_id',
                'phongs.tinh_trang',
                'phongs.dien_tich',
                'phongs.dich_vu',
                'phongs.vi_tri',
                'phongs.hinh_anh',
                'phongs.mo_ta',
                'phongs.gia_phong',
                'phongs.gia_khuyen_mai',
                'phongs.created_at',
                'phongs.updated_at',
                'loai_phongs.ten_loai_phong'
            )
            ->orderByRaw('COUNT(chi_tiet_dat_phongs.id) DESC')
            ->take(10)
            ->get();

        // Phòng giá rẻ: sắp xếp theo giá tăng dần
        $phong_gia_re = $baseQuery()
            ->orderByRaw('COALESCE(NULLIF(phongs.gia_khuyen_mai,0), phongs.gia_phong) ASC')
            ->take(10)
            ->get();

        $data_bai_viet = BaiViet::inRandomOrder()->take(10)->get();

        // Tương thích với code cũ
        $data_phong = $baseQuery()->inRandomOrder()->take(10)->get();

        return response()->json([
            'data_phong'       => $data_phong,
            'data_bai_viet'    => $data_bai_viet,
            'phong_noi_bat'    => $phong_noi_bat,
            'phong_dat_nhieu'  => $phong_dat_nhieu,
            'phong_gia_re'     => $phong_gia_re,
        ]);
    }

    public function dataLoaiPhong()
    {
        $data_loai_phong = LoaiPhong::where('tinh_trang', 1)->get();

        return response()->json([
            'data' => $data_loai_phong,
        ]);
    }

    /**
     * GET /api/all-phongs - Trả về tất cả phòng (không giới hạn số lượng)
     */
    public function getAllPhongs()
    {
        $phongs = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->where('phongs.tinh_trang', 1)
            ->orderBy('phongs.id', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $phongs,
            'total'  => $phongs->count(),
        ]);
    }

    /**
     * GET /api/tim-kiem-phong?q=ten_phong
     */
    public function timKiemPhong(Request $request)
    {
        $keyword = trim((string) $request->get('q', ''));

        $query = Phong::join('loai_phongs', 'phongs.loai_phong_id', 'loai_phongs.id')
            ->select('phongs.*', 'loai_phongs.ten_loai_phong')
            ->where('phongs.tinh_trang', 1);

        if ($keyword !== '') {
            $query->where('phongs.ten_phong', 'like', '%' . $keyword . '%');
        }

        $results = $query->orderBy('phongs.gia_phong', 'asc')->take(30)->get();

        return response()->json([
            'status'  => true,
            'keyword' => $keyword,
            'data'    => $results,
        ]);
    }
}
