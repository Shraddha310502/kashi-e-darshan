<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Order,OrderItem};

class OrderManagementController extends Controller
{
    
 public function orderManage(){
     $orders = Order::with('items')->latest()->get();
    return view ('Admin.orderManagement',compact('orders'));
 }

  public function orderShow($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('Admin.orderShow', compact('order'));
    }

     // Update Order Status
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated');
    }
    
}
