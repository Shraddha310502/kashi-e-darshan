<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\puja;
use Illuminate\Support\Facades\File;


class PujaManagementController extends Controller
{
    //

    public function pujaManage(){
        $pujas = puja::all();
        return view('Admin.pujaManagement', compact('pujas'));
    }

    public function addPuja(){
        return view('Admin.addPuja');
    }

    public function store(Request $request)
    {
            $request->validate([
            'puja_file'            => 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:2048',
            'puja_name'            => 'required|string|max:255',
            'puja_title'           => 'nullable|string|max:255',
            'puja_subtitle'        => 'nullable|string|max:255',
            'puja_description'     => 'nullable|string',
            'about_puja'           => 'nullable|string',

            // File upload (icon)
            'temple_icon'          => 'required|file|mimes:jpg,jpeg,png,pdf,webp|max:2048',

            'temple_title'         => 'nullable|string|max:255',
            'temple_description'   => 'nullable|string',

            'benefit_title_1'      => 'nullable|string|max:255',
            'benefit_title_2'      => 'nullable|string|max:255',
            'benefit_title_3'      => 'nullable|string|max:255',

            'benefit_description_1'=> 'nullable|string',
            'benefit_description_2'=> 'nullable|string',
            'benefit_description_3'=> 'nullable|string',

            // date format = dd-mm-yyyy
         'date' => 'nullable|date',

            // time (HH:MM 24h)
            'time'                 => 'nullable|date_format:H:i',
            ]);
$pujafile = uniqid('puja_').'.'.$request->puja_file->extension();
$request->puja_file->move(public_path('pujaimages'), $pujafile);

$templeicon = uniqid('icon_').'.'.$request->temple_icon->extension();
$request->temple_icon->move(public_path('pujaimages'), $templeicon);

           
            puja::create([
                'puja_file' => $pujafile,
                'puja_name' => $request->puja_name,
                'puja_title' => $request->puja_title,
                'puja_subtitle' => $request->puja_subtitle,
                'puja_description' => $request->puja_description,
                'about_puja' => $request->about_puja,
                'temple_icon' => $templeicon,
                'temple_title' => $request->temple_title,
                'temple_description' => $request->temple_description,
                'benefit_title_1' => $request->benefit_title_1,
                'benefit_title_2' => $request->benefit_title_2,
                'benefit_title_3' => $request->benefit_title_3,
                'benefit_description_1' => $request->benefit_description_1,
                'benefit_description_2' => $request->benefit_description_2,
                'benefit_description_3' => $request->benefit_description_3,
                'date' => $request->date,
                'time' => $request->time,

            ]);
       return redirect()->to('/addpuja')->with('success', 'Puja added successfully.');
    }

     public function show($id){

        $puja=puja::findOrFail($id);
        return view('Admin.puja_show',compact('puja'));

    }

    public function delete($id){
        $puja=puja::findOrFail($id);
        $puja->delete();
        return redirect()->to('/pujamanage')->with('success','Puja data delete successfuly');
    }

    public function edit($id){
        $puja=puja::findOrFail($id);
        return view('Admin.edit_puja',compact('puja'));
    }

 public function update(Request $request, $id)
{
    $puja = puja::findOrFail($id);

    $request->validate([
        'puja_file'            => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        'puja_name'            => 'required|string|max:255',
        'puja_title'           => 'nullable|string|max:255',
        'puja_subtitle'        => 'nullable|string|max:255',
        'puja_description'     => 'nullable|string',
        'about_puja'           => 'nullable|string',

        'temple_icon'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        'temple_title'         => 'nullable|string|max:255',
        'temple_description'   => 'nullable|string',

        'benefit_title_1'      => 'nullable|string|max:255',
        'benefit_title_2'      => 'nullable|string|max:255',
        'benefit_title_3'      => 'nullable|string|max:255',

        'benefit_description_1'=> 'nullable|string',
        'benefit_description_2'=> 'nullable|string',
        'benefit_description_3'=> 'nullable|string',

        'date'                 => 'nullable|date',
        'time'                 => 'nullable|date_format:H:i',
    ]);

    /* ---------- PUJA IMAGE UPDATE ---------- */
    if ($request->hasFile('puja_file')) {

        $oldPujaImage = public_path('pujaimages/'.$puja->puja_file);

        if ($puja->puja_file && File::exists($oldPujaImage)) {
            File::delete($oldPujaImage); // ✅ SAFE DELETE
        }

        $pujafile = uniqid('puja_').'.'.$request->puja_file->extension();
        $request->puja_file->move(public_path('pujaimages'), $pujafile);
        $puja->puja_file = $pujafile;
    }

    /* ---------- TEMPLE ICON UPDATE ---------- */
    if ($request->hasFile('temple_icon')) {

        $oldTempleIcon = public_path('pujaimages/'.$puja->temple_icon);

        if ($puja->temple_icon && File::exists($oldTempleIcon)) {
            File::delete($oldTempleIcon); // ✅ SAFE DELETE
        }

        $templeicon = uniqid('icon_').'.'.$request->temple_icon->extension();
        $request->temple_icon->move(public_path('pujaimages'), $templeicon);
        $puja->temple_icon = $templeicon;
    }

    /* ---------- UPDATE TEXT DATA ---------- */
    $puja->update([
        'puja_name' => $request->puja_name,
        'puja_title' => $request->puja_title,
        'puja_subtitle' => $request->puja_subtitle,
        'puja_description' => $request->puja_description,
        'about_puja' => $request->about_puja,

        'temple_title' => $request->temple_title,
        'temple_description' => $request->temple_description,

        'benefit_title_1' => $request->benefit_title_1,
        'benefit_title_2' => $request->benefit_title_2,
        'benefit_title_3' => $request->benefit_title_3,

        'benefit_description_1' => $request->benefit_description_1,
        'benefit_description_2' => $request->benefit_description_2,
        'benefit_description_3' => $request->benefit_description_3,

        'date' => $request->date,
        'time' => $request->time,
    ]);

    return redirect()->to('/pujamanage')->with('success','Puja updated successfully');
}



   



}
