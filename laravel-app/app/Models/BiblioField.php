<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblioField extends Model
{
    protected $table = 'biblio_field';
    protected $primaryKey = ['bibid', 'fieldid'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'bibid',
        'fieldid',
        'tag',
        'ind1_cd',
        'ind2_cd',
        'subfield_cd',
        'field_data',
    ];
}
