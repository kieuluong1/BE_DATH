<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DichVu extends Model
{
    protected $table = 'dich_vus';
    protected $fillable = [
        'ten_dich_vu',
        'icon',
        'tinh_trang'
    ];
}
