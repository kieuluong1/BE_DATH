<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiPhong extends Model
{
    protected $table = 'loai_phongs';

    protected $fillable = [
        'ten_loai_phong',
        'slug',
        'so_luong_giuong',
        'so_nguoi_lon',
        'so_tre_em',
        'tinh_trang'
    ];
}
