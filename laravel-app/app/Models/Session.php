<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = 'session';
    public $timestamps = false;

    protected $fillable = [
        'userid',
        'last_updated_dt',
        'token',
    ];
}
