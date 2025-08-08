<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionTypeDm extends Model
{
    protected $table = 'transaction_type_dm';
    protected $primaryKey = 'code';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'code',
        'description',
        'default_flg',
    ];
}
