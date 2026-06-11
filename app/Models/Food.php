<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable=['name','price','restuaurant_id'];

    public function restaurant(){
        return $this->belongsTo(Restaurant::class);
    }
}
