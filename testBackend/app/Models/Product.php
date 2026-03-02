<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    protected $fillable = ['id','name', 'description', 'price', 'stock', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeMinPrice($query, $value)
    {
        return $query->where('price', '>=', $value);
    }

    public function scopeMaxPrice($query, $value)
    {
        return $query->where('price', '<=', $value);
    }
}
