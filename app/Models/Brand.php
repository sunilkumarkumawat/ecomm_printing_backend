<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;
         protected $table = 'brands';


    protected $fillable = [
        'user_id',
        'name',
        'description',
        'brand_type',
        'order_by',
        'status',
    ];
 


}
