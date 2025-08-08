<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckoutPrivs extends Model
{
    protected $table = 'checkout_privs';
    protected $primaryKey = ['material_cd', 'classification'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'material_cd',
        'classification',
        'checkout_limit',
        'renewal_limit',
    ];
}
