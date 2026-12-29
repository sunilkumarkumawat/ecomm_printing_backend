<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Color extends Model
{
    use SoftDeletes;
         protected $table = 'colors';


    protected $fillable = [
        'user_id',
        'name',
        'hex_code',
        'order_by',
        'status',
    ];
 


}
