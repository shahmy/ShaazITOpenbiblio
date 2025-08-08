<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialTypeDm extends Model
{
    protected $table = 'material_type_dm';
    protected $primaryKey = 'code';
    public $timestamps = false;

    protected $fillable = [
        'description',
        'default_flg',
        'image_file',
    ];
}
