<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order_items extends Model
{
    protected $table = "order_items";
    protected $guarded = ["id"];
    public function Order(){
        return $this->belongsTo(Order::class);
    }
    public function Book(){
        return $this->belongsTo(Book::class);
    }
}
