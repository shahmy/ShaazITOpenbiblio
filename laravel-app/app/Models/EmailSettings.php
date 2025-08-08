<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSettings extends Model
{
    protected $table = 'mail_settings';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'pwd_forgotten_settings',
        'pwd_forgotten_code_duration',
        'mail_process',
        'mail_host',
        'mail_user',
        'mail_pwd',
        'mail_smtp_secure',
    ];
}
