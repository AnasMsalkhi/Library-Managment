<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "orders";
    protected $fillable = ["user_id", "status", "payment_status", "totalprice"];
    public function order_Items()
    {
        return $this->hasMany(Order_items::class,'oreder_id');
    }
     public function User()
    {
        return $this->belongsTo(User::class);
    }
}
