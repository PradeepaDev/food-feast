<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showlogin(){
        return view('login');
    }

    public function user_login(Request $request){

        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
                $request->session()->regenerate();
                $user=Auth::user();
                
                return redirect()->route('dashboard');
        }
        else{
                   return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
        }
        
    }
}
