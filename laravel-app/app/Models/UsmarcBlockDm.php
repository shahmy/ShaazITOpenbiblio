<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsmarcBlockDm extends Model
{
    protected $table = 'usmarc_block_dm';
    protected $primaryKey = 'block_nmbr';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'block_nmbr',
        'description',
    ];
}
