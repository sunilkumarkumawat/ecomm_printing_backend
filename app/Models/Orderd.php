<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orderd extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'orders';

    protected $fillable = [
        'order_id',
        'user_id',
        'image',
        'category_id',
        'product_name',
        'order_list',
        'payment_method',
        'payment_screenshot',
        'payment_screenshot',
        'razorpay_payment_id',
        'order_date',
        'address_id',
        'total_amount',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
    }

    public function histories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id', 'id');
    }
}
