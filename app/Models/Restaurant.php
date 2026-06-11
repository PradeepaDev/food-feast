<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
   protected $fillable=['name','address','logo','phone'];

   public function foods(){

       return $this->hasMany(Food::class);
   }
}
