<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class NguoiDung extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'nguoi_dungs';

    protected $fillable = [
        'email',
        'password',
        'ho_ten',
        'so_dien_thoai',
        'dia_chi',
        'can_cuoc_cong_dan',
        'anh_dai_dien',
        'tinh_trang',
        'gioi_tinh',
        'otp',
        'uuid_qr',
        'is_admin',
    ];

    public function datPhongs()
    {
        return $this->hasMany(DatPhong::class, 'id_khach_hang');
    }

    public function chiTietDatPhongs()
    {
        return $this->hasMany(ChiTietDatPhong::class, 'id_nguoi_dung');
    }

    public function lichSuDatPhongs()
    {
        return $this->hasMany(LichSuDatPhong::class, 'id_nguoi_dung');
    }

    public function danhGias()
    {
        return $this->hasMany(DanhGia::class, 'id_nguoi_dung');
    }

    public function yeuThiches()
    {
        return $this->hasMany(YeuThich::class, 'id_nguoi_dung');
    }
}
