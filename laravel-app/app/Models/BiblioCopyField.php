<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioCopyField extends Model
{
    protected $table = 'biblio_copy_fields';
    protected $primaryKey = ['bibid', 'copyid', 'code'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'bibid',
        'copyid',
        'code',
        'data',
    ];
}
