<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioCopyFieldsDm extends Model
{
    protected $table = 'biblio_copy_fields_dm';
    protected $primaryKey = 'code';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'code',
        'description',
        'default_flg',
    ];
}
