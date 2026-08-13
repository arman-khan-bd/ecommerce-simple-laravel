<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = ['badge', 'title', 'subtitle', 'image', 'button_text', 'button_url', 'animation_effect', 'overlay_style', 'is_active', 'order'];
}
