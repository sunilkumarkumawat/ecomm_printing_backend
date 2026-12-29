<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;  // ये लाइन देखें

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SubSubCategory;

class Product extends Model
{
    use HasFactory, SoftDeletes;  // SoftDeletes trait लग रहा है

    protected $fillable = [
        'user_id',
        'name',
        'category_id',
        'subcategory_id',
        'subsubcategory_id',
        'brand_id',
        'type',
        'price',
        'discount_price',
        'description',
        'status',
        'customizable',
    ];

  

 // App\Models\Product.php

public function variations()
{
    return $this->hasMany(ProductVariation::class, 'product_id');
}
// Product.php

public function category()
{
    return $this->belongsTo(CategoryModel::class);
}

public function brand()
{
    return $this->belongsTo(Brand::class);
}

public function subSubcategory()
{
    return $this->belongsTo(SubSubCategory::class, 'subsubcategory_id');
}

public function images()
{
    return $this->hasMany(ProductImage::class, 'product_id');
}

}
