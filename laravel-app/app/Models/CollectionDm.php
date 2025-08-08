<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionDm extends Model
{
    protected $table = 'collection_dm';
    protected $primaryKey = 'code';
    public $timestamps = false;

    protected $fillable = [
        'description',
        'default_flg',
        'days_due_back',
        'daily_late_fee',
    ];
}
