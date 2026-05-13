<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietDatPhong extends Model
{
    protected $table = 'chi_tiet_dat_phongs';

    protected $fillable = [
        'id_phong',
        'id_dat_phong',
        'ngay_den',
        'ngay_di',
        'gia_phong',
        'id_nguoi_dung'
    ];

    public function phong()
    {
        return $this->belongsTo(Phong::class, 'id_phong');
    }

    public function datPhong()
    {
        return $this->belongsTo(DatPhong::class, 'id_dat_phong');
    }
}
