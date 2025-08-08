<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailMessages extends Model
{
    protected $table = 'mail_messages';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'mail_message_type',
        'mail_from_mail',
        'mail_from_name',
        'mail_subject',
        'mail_body_html',
        'mail_body_plain',
        'mail_html',
    ];
}
