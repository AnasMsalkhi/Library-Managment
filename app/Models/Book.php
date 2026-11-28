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
