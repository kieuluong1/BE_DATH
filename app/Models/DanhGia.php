<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhGia extends Model
{
    protected $table = 'danh_gias';

    protected $fillable = [
        'id_phong',
        'id_nguoi_dung',
        'so_sao',
        'noi_dung',
    ];

    public function phong()
    {
        return $this->belongsTo(Phong::class, 'id_phong');
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_dung');
    }
}

