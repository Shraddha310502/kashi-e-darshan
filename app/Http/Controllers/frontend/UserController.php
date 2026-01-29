<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\register;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //

    public function user(){
        return view('User.register');
    }

    public function store(Request $request){
        
        register::create([
        'name'=>$request->name,
        'phone'=>$request->phone,
        'email'=>$request->email,
        'password'=>bcrypt($request->password),

        ]);
        
  return redirect()->to('/userregister')->with('success','User Registration done successfully');
    }

    public function userLogin(){
        return view('User.login');
    }

      public function login(Request $request){
        $credentials=$request->only('email','password');
        if(Auth::guard('register')->attempt($credentials))
        {
            
            return redirect()->intended('/');

        }

        return back()->with('error','Invalid email or password');
    }

public function logout(Request $request)
{
    Auth::guard('register')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}

}
