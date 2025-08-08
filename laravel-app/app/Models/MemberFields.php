<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberFields extends Model
{
    protected $table = 'member_fields';
    protected $primaryKey = ['mbrid', 'code'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'mbrid',
        'code',
        'data',
    ];
}
