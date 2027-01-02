<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = "books";
    protected $fillable = ["name","author","price","category","description","quantity"];
    public function Users()
    {
        return $this->belongsToMany(User::class, "books_users", "user_id", "book_id");
    }
     public function order_item()
    {
        return $this->hasMany(Order_items::class);
    }
     public function favoriets()
    {
        return $this->belongsToMany(User::class,'favoriets');
    }
}
