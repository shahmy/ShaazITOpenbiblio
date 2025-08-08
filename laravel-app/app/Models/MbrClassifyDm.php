<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbrClassifyDm extends Model
{
    protected $table = 'mbr_classify_dm';
    protected $primaryKey = 'code';
    public $timestamps = false;

    protected $fillable = [
        'description',
        'default_flg',
        'max_fines',
    ];
}
