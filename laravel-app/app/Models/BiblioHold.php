<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioHold extends Model
{
    protected $table = 'biblio_hold';
    protected $primaryKey = ['bibid', 'copyid', 'holdid'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'bibid',
        'copyid',
        'holdid',
        'hold_begin_dt',
        'mbrid',
    ];
}
