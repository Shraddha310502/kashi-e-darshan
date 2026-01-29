<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChadhavaProduct;
use App\Models\Order;
use App\Models\OrderItem;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request){
        $product=ChadhavaProduct::findOrFail($request->product_id);
       $cart = session()->get('cart', []);

       if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += 1;
        } else {
            $cart[$product->id] = [
                'id'    => $product->id,
                'name'  => $product->heading,
                'price' => $product->price,
                'image' => $product->product_image,
                'qty'   => 1
            ];
        }

        session()->put('cart', $cart);

         return response()->json([
            'success' => true,
            'count' => count($cart),
            'cart' => $cart
        ]);

    }


    public function list()
{
    $cart = session()->get('cart', []);

    return response()->json([
        'items' => array_values($cart),
        'count' => count($cart),
        'total' => collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        })
    ]);
}

public function updateQty(Request $request)
{
    $cart = session()->get('cart', []);
    $id = $request->id;
    $type = $request->type; // plus | minus

    if (isset($cart[$id])) {
        if ($type === 'plus') {
            $cart[$id]['qty'] += 1;
        } elseif ($type === 'minus' && $cart[$id]['qty'] > 1) {
            $cart[$id]['qty'] -= 1;
        }
    }

    session()->put('cart', $cart);

    return response()->json(['success' => true]);
}

public function remove(Request $request)
{
    $cart = session()->get('cart', []);
    unset($cart[$request->id]);
    session()->put('cart', $cart);

    return response()->json(['success' => true]);
}

public function checkout()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect('/')->with('error', 'Your cart is empty');
    }

    return view('Frontend.checkout', compact('cart'));
}

  
 
  public function placeOrder(Request $request)
{
   

    // 2️⃣ Cart check
    $cart = session('cart');
    if (!$cart || count($cart) == 0) {
        return redirect('/')->with('error', 'Cart is empty');
    }

    // 3️⃣ Total calculate
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // 4️⃣ Order create (STATUS = PENDING)
    $order = Order::create([
        'user_id' => Auth::guard('register')->id(),
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
        'payment_method' => $request->payment_method,
        'total' => $total,
        'status' => 'pending'
    ]);

    // 5️⃣ Order items save
    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'product_name' => $item['name'],
            'price' => $item['price'],
            'qty' => $item['qty'],
        ]);
    }

    // 6️⃣ COD FLOW
    if ($request->payment_method === 'COD') {
        $order->update(['status' => 'placed']);
        session()->forget('cart');
        return redirect()->route('order.success');
    }

    // 7️⃣ ONLINE PAYMENT FLOW
    if ($request->payment_method === 'RAZORPAY') {
        return redirect()->route('razorpay.pay', $order->id);
    }

    return back()->with('error', 'Invalid payment method');
}

public function razorpayPay(Order $order)
{
    $api = new Api(
        config('services.razorpay.key'),
        config('services.razorpay.secret')
    );

    $razorpayOrder = $api->order->create([
        'receipt' => 'order_'.$order->id,
        'amount' => $order->total * 100,
        'currency' => 'INR'
    ]);

    $order->update([
        'razorpay_order_id' => $razorpayOrder['id']
    ]);

    return view('Frontend.razorpay', compact('order', 'razorpayOrder'));
}


}
