<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;


use Illuminate\Http\Request;

use App\Models\priest;

class priestManagementController extends Controller
{
    //
 
   public function addPriest(){
    return view('Admin.addPriest');
   }
   
  public function store(Request $request){
      
      $request->validate([
          'fullname' => 'required|string|max:255',
          'email' => 'required|email|max:255|unique:priests,email',
          'password' => 'required|string|min:8|confirmed',
          'mobile' => 'required|digits_between:10,15',
          'date' => 'required|date',
          'time' => 'required|date_format:H:i',
    ]);

    priest::create([
        'fullname' => $request->fullname,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'mobile' => $request->mobile,
        'date' => $request->date,
        'time' => $request->time,
    ]);

 return redirect()->to('/priestmanage')->with('success','Priest registered successfully');
    
   }

     public function priestManage(){
        $priests=priest::all();

    return view('Admin.priestManagement',compact('priests'));
   }

   public function priestDelete($id){
    $priests=priest::findOrFail($id);
    $priests->delete();
    return redirect()->to('/priestmanage')->with('success','Priest Deleted Successfully');
   }

 public function editPriest($id)
 {
        $priest=priest::findOrFail($id);
        return view('Admin.editPriest',compact('priest'));
        
 } 

    public function updatePriest(Request $request,$id){
          $priest=priest::findOrFail($id);
              
            $data = $request->validate([
                'fullname' => 'required',
                'email' => 'required',
                'password'=>'required',
                'mobile'=>'required',
                'date'=>'required',
                'time'=>'required',

            ]);

         $priest->update($data);

           return redirect()->to('/priestmanage')->with('success','Data updated successfully'); 

    }






}
