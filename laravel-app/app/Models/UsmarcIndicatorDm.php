<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsmarcIndicatorDm extends Model
{
    protected $table = 'usmarc_indicator_dm';
    protected $primaryKey = ['tag', 'indicator_nmbr', 'indicator_cd'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'tag',
        'indicator_nmbr',
        'indicator_cd',
        'description',
    ];
}
