<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'primary_color',
        'secondary_color',
        'accent_color',
        'button_color',
        'font_color',
        'font_style',
        'bg_color',
        'color_mode',
        'dark_bg',
        'preview_image',
        'is_active',
    ];
}
