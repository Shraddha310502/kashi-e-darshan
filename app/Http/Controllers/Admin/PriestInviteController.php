<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PriestInvite;
use App\Mail\PriestInviteMail;
use Illuminate\Support\Facades\Mail;


class PriestInviteController extends Controller
{
     public function priestInvite(){
        return view('Admin.priestInvite');
    }
    public function store(Request $request)
    {
        $request->validate([
            'priest_name' => 'required',
            'priest_email' => 'required',
            'priest_phone' => 'required',
            'puja_name' => 'required',
            'puja_date' => 'required',
            'puja_time' => 'required',
            'address' => 'required',
        ]);

        $data=PriestInvite::create($request->all());

        //send mail to priest
        Mail::to($request->priest_email)->send(new PriestInviteMail($data));

        return redirect()->to('/priestinvite')->with('success', 'Priest invited successfully and email sent.');
    }


}