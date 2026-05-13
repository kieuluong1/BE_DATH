<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LichSuDatPhong extends Model
{
    protected $table = 'lich_su_dat_phongs';

    protected $fillable = [
        'id_dat_phong',
        'id_nguoi_dung',
        'trang_thai',
        'ghi_chu',
    ];

    public function datPhong()
    {
        return $this->belongsTo(DatPhong::class, 'id_dat_phong');
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'id_nguoi_dung');
    }
}

