<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberAccount extends Model
{
    protected $table = 'member_account';
    protected $primaryKey = ['mbrid', 'transid'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'mbrid',
        'transid',
        'create_dt',
        'create_userid',
        'transaction_type_cd',
        'amount',
        'description',
    ];
}
