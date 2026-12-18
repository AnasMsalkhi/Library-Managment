<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "orders";
    protected $fillable = ["user_id", "status", "payment_status", "totalprice"];
    public function Order_items()
    {
        return $this->hasMany(Order_items::class);
    }
     public function User()
    {
        return $this->belongsTo(User::class);
    }
}
