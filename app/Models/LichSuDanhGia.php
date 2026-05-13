<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichSuDanhGia extends Model
{
    protected $table = 'lich_su_danh_gias';

    protected $fillable = [
        'id_danh_gia',
        'id_nguoi_dung',
        'hanh_dong',
        'noi_dung_cu',
        'noi_dung_moi',
    ];
}

