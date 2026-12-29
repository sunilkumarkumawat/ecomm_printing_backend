<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    use HasFactory;

    protected $table = 'delivery_addresses';

    protected $fillable = [
       'user_id', 'house_no', 'road_area_colony', 'city', 'state', 'pincode', 'status',

    ];

    /**
     * Get the user that owns the delivery address.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
