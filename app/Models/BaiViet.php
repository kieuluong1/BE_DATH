<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaiViet extends Model
{
    protected $table = 'bai_viets';
    protected $fillable = [
        'ten_bai_viet',
        'slug',
        'noi_dung',
        'hinh_anh',
        'trang_thai',
        'luot_xem',
    ];
}
