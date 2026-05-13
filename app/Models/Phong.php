<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phong extends Model
{
    protected $table = 'phongs';

    protected $fillable = [
        'ten_phong',
        'loai_phong_id',
        'tinh_trang',
        'dien_tich',
        'dich_vu',
        'vi_tri',
        'hinh_anh',
        'mo_ta',
        'gia_phong',
        'gia_khuyen_mai'
    ];

    public function loaiPhong()
    {
        return $this->belongsTo(LoaiPhong::class, 'loai_phong_id');
    }

    public function chiTietDatPhongs()
    {
        return $this->hasMany(ChiTietDatPhong::class, 'id_phong');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGia::class, 'id_phong');
    }
}
