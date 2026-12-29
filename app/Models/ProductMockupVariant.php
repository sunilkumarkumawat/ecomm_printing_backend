<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductMockupVariant extends Model
{
    protected $fillable = [
        'mockup_id',
        'product_id',
        'variation_id',
        'color_id',
        'variant_name',
        'variant_color_hex',
        'size_id',
        'size',
        'quantity'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'product_id' => 'integer',
        'variation_id' => 'integer',
        'color_id' => 'integer',
        'size_id' => 'integer'
        // Removed mockup_id from casts since it's now a string
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // If you have a ProductMockup model, uncomment this
    // public function mockup()
    // {
        // return $this->belongsTo(ProductMockup::class, 'mockup_id');
    // }
}
