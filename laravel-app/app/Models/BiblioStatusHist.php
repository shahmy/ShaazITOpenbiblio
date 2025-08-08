<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioStatusHist extends Model
{
    protected $table = 'biblio_status_hist';
    public $timestamps = false;

    protected $fillable = [
        'bibid',
        'copyid',
        'status_cd',
        'status_begin_dt',
        'due_back_dt',
        'mbrid',
        'renewal_count',
    ];
}
