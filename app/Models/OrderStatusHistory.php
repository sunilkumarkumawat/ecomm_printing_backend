<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    protected $fillable = [
        'order_id', 'old_status', 'new_status', 'note', 'changed_at'
    ];

    public $timestamps = false;

    public function order()
    {
        return $this->belongsTo(Orderd::class, 'order_id');
    }
}
