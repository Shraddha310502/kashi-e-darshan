<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\puja;
use App\models\chadhavaSewa;
use App\Models\ChadhavaProduct;

class FrontendController extends Controller
{
    //

    public function index(){
        $pujas=puja::paginate(2);
        $chadhavas=chadhavaSewa::paginate(4);
        return view('Frontend.index',compact('pujas','chadhavas'));
    }
    public function puja(){
        $puja=puja::all();
        return view('Frontend.puja',compact('puja'));
    }
     public function chadhava(){
        $chadhava=ChadhavaSewa::all();
        return view('Frontend.chadhava_sewa',compact('chadhava'));
    }
     public function question(){
        return view('Frontend.ask_a_que');
    }
     public function temple(){
        return view('Frontend.temples');
    }

    public function panchang(){
        return view('Frontend.panchang');
    }
     public function contact(){
        return view('Frontend.contact_us');
    }
     public function remedyPuja($id){
         $item = puja::findOrFail($id); 
        return view('Frontend.remedypuja',compact('item'));
    }

    public function chadhavaOffering($id){
        $chadhava=ChadhavaSewa::findOrFail($id);
        $products=chadhavaProduct::all();
        return view('Frontend.chadhava_offering',compact('chadhava','products'));
    }

}
