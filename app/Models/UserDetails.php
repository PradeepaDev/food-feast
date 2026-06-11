<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 use Illuminate\Foundation\Auth\User as Authenticatable;   // 👈 instead of Model

class UserDetails extends Authenticatable
{       protected $table='user_details';
        protected $fillable=['name','email','password'];

        protected $hidden=['password'];

        public function orders(){
                return $this->hasMany(Order::class);
        }
}
