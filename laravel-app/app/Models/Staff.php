<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'userid';
    public $timestamps = false;

    protected $fillable = [
        'create_dt',
        'last_change_dt',
        'last_change_userid',
        'username',
        'pwd',
        'pwd_timeout',
        'pwd_forgotten',
        'pwd_forgotten_time',
        'last_name',
        'first_name',
        'email',
        'suspended_flg',
        'admin_flg',
        'circ_flg',
        'circ_mbr_flg',
        'catalog_flg',
        'reports_flg',
    ];
}
