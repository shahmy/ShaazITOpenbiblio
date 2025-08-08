<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioCopy extends Model
{
    protected $table = 'biblio_copy';
    protected $primaryKey = ['bibid', 'copyid'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'bibid',
        'copyid',
        'create_dt',
        'copy_desc',
        'barcode_nmbr',
        'status_cd',
        'status_begin_dt',
        'due_back_dt',
        'mbrid',
        'renewal_count',
    ];
}
