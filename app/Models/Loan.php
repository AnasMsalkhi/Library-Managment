<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table='loans';
    protected $fillable=['user_id','book_id','loan_date','return_date'];
    public function user(){
        return $this->belongsto(User::class);
    }
}
    public function Users(){
        return $this->belongsTo(User::class);    
}

}
