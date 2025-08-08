<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberFieldsDm extends Model
{
    protected $table = 'member_fields_dm';
    protected $primaryKey = 'code';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'code',
        'description',
        'default_flg',
    ];
}
