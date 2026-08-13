<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'details',
        'price',
        'old_price',
        'image',
        'gallery',
        'attribute_prices',
        'tags',
        'is_popular',
        'rating',
        'reviews_count',
        'stock',
    ];

    protected $casts = [
        'gallery' => 'array',
        'attribute_prices' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
