<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialUsmarcXref extends Model
{
    protected $table = 'material_usmarc_xref';
    protected $primaryKey = 'xref_id';
    public $timestamps = false;

    protected $fillable = [
        'materialCd',
        'tag',
        'subfieldCd',
        'descr',
        'required',
        'cntrltype',
    ];
}
