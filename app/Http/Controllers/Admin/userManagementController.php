<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\register;

class userManagementController extends Controller
{
    //

      
      public function userManage(){

         $registrations=register::all();
        return view('Admin.userManagement',compact('registrations'));
    }

    public function userDelete($id)
    {
        $registrations=register::findOrFail($id);
        $registrations->delete();
        return redirect()->to('/usermanage')->with('success','data delete successfuly');
    }
}
