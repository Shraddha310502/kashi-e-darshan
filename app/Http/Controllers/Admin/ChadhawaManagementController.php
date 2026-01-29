<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\ChadhavaSewa;

class ChadhawaManagementController extends Controller
{
    //

    public function chadhawaManage(){
        $chadhavas=ChadhavaSewa::all();
        return view('Admin.chadhawaManagement',compact('chadhavas'));
    }

    public function addChadhawa(){
        return view('Admin.addChadhawa');
    }

   public function store(Request $request)
{
     $request->validate([
        'puja_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'temple_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'calendar_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'puja_name'   => 'required|string|max:255',
        'puja_title'  => 'nullable|string|max:255',
        'puja_subtitle' => 'nullable|string|max:255',

        'temple_title' => 'nullable|string|max:255',
        'temple_description' => 'nullable|string',

        'date' => 'nullable|date',
        'time' => 'nullable',

        'puja_chadhava_description' => 'nullable|string',
    ]);

  
   $pujafile = uniqid('puja_').'.'.$request->puja_image->extension();
$request->puja_image->move(public_path('chadhava_images'), $pujafile);

$templeicon = uniqid('temple_').'.'.$request->temple_icon->extension();
$request->temple_icon->move(public_path('chadhava_images'), $templeicon);

  
$calendericon = uniqid('calender_').'.'.$request->calendar_icon->extension();
$request->calendar_icon->move(public_path('chadhava_images'), $calendericon);

       ChadhavaSewa::create([
                'puja_image' => $pujafile,
                'puja_name' => $request->puja_name,
                'puja_title' => $request->puja_title,
                'puja_subtitle' => $request->puja_subtitle,
               
               
                'temple_icon' => $templeicon,
                'temple_title' => $request->temple_title,
                'calendar_icon'=>$calendericon,
                'temple_description' => $request->temple_description,
               
                'date' => $request->date,
                'time' => $request->time,
                'puja_chadhava_description'=>$request->puja_chadhava_description,

            ]);

    return redirect()->to('/addchadhawa')->with('success', 'Chadhava Sewa added successfully');
}

 public function delete($id){
        $chadhava=ChadhavaSewa::findOrFail($id);
        $chadhava->delete();
        return redirect()->to('/chadhawamanage')->with('success','Puja data delete successfuly');
    }

      public function edit($id){
        $chadhava=ChadhavaSewa::findOrFail($id);
        return view('Admin.edit_chadhava',compact('chadhava'));
    }
    
    public function update(Request $request, $id)
{
    $chadhava = ChadhavaSewa::findOrFail($id);

   $request->validate([
        'puja_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'temple_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'calendar_icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'puja_name'   => 'required|string|max:255',
        'puja_title'  => 'nullable|string|max:255',
        'puja_subtitle' => 'nullable|string|max:255',

        'temple_title' => 'nullable|string|max:255',
        'temple_description' => 'nullable|string',

        'date' => 'nullable|date',
        'time' => 'nullable',

        'puja_chadhava_description' => 'nullable|string',
    ]);

    /* ---------- CHADHAVA IMAGE UPDATE ---------- */
    if ($request->hasFile('puja_image')) {

        $oldPujaImage = public_path('chadhava_images/'.$chadhava->puja_image);

        if ($chadhava->puja_image && File::exists($oldPujaImage)) {
            File::delete($oldPujaImage); // ✅ SAFE DELETE
        }

        $pujafile = uniqid('puja_').'.'.$request->puja_image->extension();
        $request->puja_image->move(public_path('chadhava_images'), $pujafile);
        $chadhava->puja_image = $pujafile;
    }

    /* ---------- TEMPLE ICON UPDATE ---------- */
    if ($request->hasFile('temple_icon')) {

        $oldTempleIcon = public_path('chadhava_images/'.$chadhava->temple_icon);

        if ($chadhava->temple_icon && File::exists($oldTempleIcon)) {
            File::delete($oldTempleIcon); // ✅ SAFE DELETE
        }

        $templeicon = uniqid('temple_').'.'.$request->temple_icon->extension();
        $request->temple_icon->move(public_path('chadhava_images'), $templeicon);
        $chadhava->temple_icon = $templeicon;
    }

    // Calender icon update 
 if ($request->hasFile('calendar_icon')) {

        $oldTempleIcon = public_path('chadhava_images/'.$chadhava->calendar_icon);

        if ($chadhava->calendar_icon && File::exists($oldTempleIcon)) {
            File::delete($oldTempleIcon); // ✅ SAFE DELETE
        }

        $calendaricon = uniqid('temple_').'.'.$request->calendar_icon->extension();
        $request->calendar_icon->move(public_path('chadhava_images'), $calendaricon);
        $chadhava->calendar_icon = $calendaricon;
    }


    /* ---------- UPDATE TEXT DATA ---------- */
    $chadhava->update([
        'puja_name' => $request->puja_name,
        'puja_title' => $request->puja_title,
        'puja_subtitle' => $request->puja_subtitle,
        

        'temple_title' => $request->temple_title,
        'temple_description' => $request->temple_description,

        
        'date' => $request->date,
        'time' => $request->time,

        'puja_chadhava_description'=>$request->puja_chadhava_description,
    ]);

     return redirect()->to('/chadhawamanage')->with('success','Chadhava data updated successfuly');
}


}
