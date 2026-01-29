<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;



class AdminController extends Controller
{
    //
   public function admin()
   {
        return view('admin_login');
    }

        public function login(Request $request){
        $credentials=$request->only('email','password');
        if(Auth::guard('admin')->attempt($credentials))
        {
            
            return redirect()->intended('/adminDash');

        }

        return back()->with('error','Invalid email or password');
    }
 
  public function adminDash(){
     return  view('Admin.index');
  }

   public function logout(Request $request){
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin');
    }



}
