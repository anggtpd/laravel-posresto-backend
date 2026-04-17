<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'description',
        'image',
        'stock',
        'category_id',
        'is_available',
        'is_favorite',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
