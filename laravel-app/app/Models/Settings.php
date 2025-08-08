<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $table = 'settings';
    public $timestamps = false;

    protected $fillable = [
        'library_name',
        'library_image_url',
        'use_image_flg',
        'library_hours',
        'library_phone',
        'library_url',
        'opac_url',
        'session_timeout',
        'items_per_page',
        'version',
        'themeid',
        'purge_history_after_months',
        'block_checkouts_when_fines_due',
        'hold_max_days',
        'locale',
        'charset',
        'html_lang_attr',
        'login_attempts',
        'pwd_timeout',
        'mbraccount_online',
    ];
}
