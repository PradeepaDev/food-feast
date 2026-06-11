<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserDetails;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function adduser(Request $request){
      
        $request->validate([
                'username'=>'required',
                'email'=>'required|email|unique:user_details,email',
                'password'=>'required|min:6'
        ]);

        if(UserDetails::where('email',$request->email)->exists()){
        return redirect()->route('register')->with('error','Email already registered.Please login');

        }

        UserDetails::create([
               'name'=>$request->username,
                'email'=>$request->email,
                'password'=>Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success','Registration successfully! Please login');
    }
}
