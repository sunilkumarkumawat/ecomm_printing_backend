<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'size_id',  // will store "3,4,5"
        'color_id',
        'mrp',
        'image',
        'custom_image',
    ];

    protected $casts = [
        'custom_image' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Optional Helper (convert "3,4,5" to array)
    public function getSizeIdsAttribute()
    {
        return $this->size_id ? explode(',', $this->size_id) : [];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'size_variation', 'variation_id', 'size_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'variation_id');
    }

}

