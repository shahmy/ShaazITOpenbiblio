<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsmarcSubfieldDm extends Model
{
    protected $table = 'usmarc_subfield_dm';
    protected $primaryKey = ['tag', 'subfield_cd'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'tag',
        'subfield_cd',
        'description',
        'repeatable_flg',
    ];
}
