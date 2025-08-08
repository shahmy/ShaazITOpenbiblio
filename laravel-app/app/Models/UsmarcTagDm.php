<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsmarcTagDm extends Model
{
    protected $table = 'usmarc_tag_dm';
    protected $primaryKey = ['block_nmbr', 'tag'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'block_nmbr',
        'tag',
        'description',
        'ind1_description',
        'ind2_description',
        'repeatable_flg',
    ];
}
