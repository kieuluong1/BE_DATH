<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanBe extends Model
{
    protected $table = 'ban_bes';
    protected $fillable = [
        'nguoi_dung_1',
        'nguoi_dung_2',
        'is_chap_nhan',
    ];
}
