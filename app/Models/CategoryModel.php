<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryModel extends Model
{
    use SoftDeletes;
         protected $table = 'categories';


    protected $fillable = [
        'user_id',
        'name',
        'category_type',
        'icon',
        'desktop_image',
        'mobile_image',
        'url_key',
        'description',
        'category_id',
        'order_by',
        'status',
        'features',
    ];
 
 public function subcategories()
    {
        return $this->hasMany(CategoryModel::class, 'category_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id', 'id');
    }

public function scopeMainCategories($query)
    {
        return $query->whereNull('category_id')->orWhere('category_id', 0);
    }

    // Scope to get only active categories
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
