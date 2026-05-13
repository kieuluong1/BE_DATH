<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YeuThich extends Model
{
    protected $table = 'yeu_thichs';
    protected $fillable = [
        'id_nguoi_dung',
        'id_phong',
    ];

}
