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
        'brand',
        'description',
        'price',
        'old_price',
        'icon',
        'flavor',
        'weight',
        'servings',
        'rating',
        'reviews_count',
        'in_stock',
        'featured',
    ];

    protected $casts = [
        'in_stock' => 'boolean',
        'featured' => 'boolean',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function hasDiscount()
    {
        return $this->old_price && $this->old_price > $this->price;
    }
}
