<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $table = 'theme';
    protected $primaryKey = 'themeid';
    public $timestamps = false;

    protected $fillable = [
        'theme_name',
        'title_bg',
        'title_font_face',
        'title_font_size',
        'title_font_bold',
        'title_font_color',
        'title_align',
        'primary_bg',
        'primary_font_face',
        'primary_font_size',
        'primary_font_color',
        'primary_link_color',
        'primary_error_color',
        'alt1_bg',
        'alt1_font_face',
        'alt1_font_size',
        'alt1_font_color',
        'alt1_link_color',
        'alt2_bg',
        'alt2_font_face',
        'alt2_font_size',
        'alt2_font_color',
        'alt2_link_color',
        'alt2_font_bold',
        'border_color',
        'border_width',
        'table_padding',
    ];
}
