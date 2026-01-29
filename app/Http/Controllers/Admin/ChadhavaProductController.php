<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChadhavaProduct;
use Illuminate\Support\Facades\File;

class ChadhavaProductController extends Controller
{
    
  public function productManage(){
    $products=ChadhavaProduct::all();
    return view('Admin.productManagement',compact('products'));
  }

  public function product(){
    return view('Admin.add_chadhava_product');
  }

  public function store(Request $request){
   
  $request->validate([
    'heading'=>'required|string|max:255',
    'description'=>'required|string|max:255',
    'price'=>'required',
    'product_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
    
  ]);

  $productImage=uniqid('product_').'.'.$request->product_image->extension();
  $request->product_image->move(public_path('chadhava_product_images'),$productImage);

  ChadhavaProduct::create([
    'heading'=>$request->heading,
    'description'=>$request->description,
    'price'=>$request->price,
    'product_image'=>$productImage,
  ]);

  return redirect()->to('/productmanage')->with('success','Product Added Successfully');

  }

    public function delete($id){
        $product=ChadhavaProduct::findOrFail($id);
        $product->delete();
        return redirect()->to('/productmanage')->with('success','Product delete successfuly');
    }

     public function edit($id){
        $product=ChadhavaProduct::findOrFail($id);
        return view('Admin.edit_product',compact('product'));
    }

    public function update(Request $request,$id){
        $product=ChadhavaProduct::findOrFail($id);

        $request->validate([
              'heading'=>'required|string|max:255',
    'description'=>'required|string|max:255',
    'price'=>'required',
    'product_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

         if ($request->hasFile('product_image')) {

        $oldPujaImage = public_path('chadhava_product_images/'.$product->product_image);

        if ($product->product_image && File::exists($oldPujaImage)) {
            File::delete($oldPujaImage); // ✅ SAFE DELETE
        }

        $productImage = uniqid('product_').'.'.$request->product_image->extension();
        $request->product_image->move(public_path('chadhava_product_images'), $productImage);
        $product->product_image = $productImage;
    }

     $product->update([
        'heading'=>$request->heading,
    'description'=>$request->description,
    'price'=>$request->price,
    
    ]);

    return redirect()->to('/productmanage')->with('success','Product Data Updated successfully');

    

    }
    


  


}
