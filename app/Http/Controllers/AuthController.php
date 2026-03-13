<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Hash;

class AuthController extends Controller
{
    function registerForm(){ return view('auth.register'); }

    function register(Request $r){
        User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>bcrypt($r->password)
        ]);
        return redirect('/login');
    }

    function loginForm(){ return view('auth.login'); }

    function login(Request $r){
        $user = User::where('email',$r->email)->first();
        if($user && Hash::check($r->password,$user->password)){
            session(['user_id'=>$user->id]);
            return redirect('/posts');
        }
        return back();
    }

    function logout(){
        session()->forget('user_id');
        return redirect('/login');
    }
}
