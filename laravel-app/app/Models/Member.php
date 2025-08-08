<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member';
    protected $primaryKey = 'mbrid';
    public $timestamps = false;

    protected $fillable = [
        'barcode_nmbr',
        'create_dt',
        'last_change_dt',
        'last_change_userid',
        'last_name',
        'first_name',
        'pwd',
        'pwd_timeout',
        'pwd_forgotten',
        'pwd_forgotten_time',
        'address',
        'home_phone',
        'work_phone',
        'email',
        'classification',
        'mbrshipend',
    ];
}
