<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable=['name','author','quanity','price','description'];
    public function users(){
        return $this->belongstomany(User::class,'users_books');
    }
}

    protected $table = "books";
    protected $fillable = ["name","author","price","category","description","quantity"];
    public function Users()
    {
        return $this->belongsToMany(User::class, "books_users", "user_id", "book_id");
    }
}
