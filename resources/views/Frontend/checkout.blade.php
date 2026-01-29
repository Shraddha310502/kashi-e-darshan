<!DOCTYPE html>
<html lang="en">
<head>
    @include('Frontend.layout.link')
    <style>
        .checkout-wrapper{
            background:#f8f5f0;
            padding:40px 0;
        }
        .checkout-card{
            background:#fff;
            border-radius:12px;
            padding:30px;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
        }
        .checkout-title{
            color:#590213;
            font-weight:700;
            margin-bottom:25px;
        }
        .form-label{
            font-weight:600;
            color:#333;
        }
        .place-order-btn{
            background:#590213;
            color:#fff;
            border:none;
            padding:12px;
            width:100%;
            border-radius:30px;
            font-size:16px;
            font-weight:600;
            transition:.3s;
        }
        .place-order-btn:hover{
            background:#FE9124;
            color:#000;
        }
        .summary-box{
            background:#fff7ee;
            padding:20px;
            border-radius:12px;
        }
        .summary-title{
            font-weight:700;
            color:#590213;
            margin-bottom:15px;
        }
        .summary-item{
            display:flex;
            justify-content:space-between;
            margin-bottom:10px;
            font-size:15px;
        }
        .summary-total{
            border-top:1px dashed #ccc;
            padding-top:10px;
            font-weight:700;
            font-size:18px;
        }
    </style>
</head>
<body>

@include('Frontend.layout.header')

<div class="checkout-wrapper">
    <div class="container">
        <div class="row g-4">

            <!-- LEFT : Billing Form -->
            <div class="col-lg-7">
                <div class="checkout-card">
                    <h3 class="checkout-title">Billing Details</h3>

                    <form method="POST" action="{{ route('place.order') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="3" class="form-control" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Payment Method</label>
                            <select  name="payment_method" class="form-select">
                                <option  value="COD">Cash on Delivery</option>
                                 <option value="RAZORPAY">Online Payment</option>
                                 
                            </select>
                             <!-- <input type="hidden" name="payment_method" value="COD"> -->
                        </div>
                         
                        
                        <button type="submit" class="place-order-btn">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>

            <!-- RIGHT : Order Summary -->
            <div class="col-lg-5">
                <div class="summary-box">
                    <h4 class="summary-title">Order Summary</h4>

                    @php $total = 0; @endphp

                    @foreach(session('cart', []) as $item)
                        @php $total += $item['price'] * $item['qty']; @endphp
                        <div class="summary-item">
                            <span>{{ $item['name'] }} × {{ $item['qty'] }}</span>
                            <span>₹ {{ $item['price'] * $item['qty'] }}</span>
                        </div>
                    @endforeach

                    <div class="summary-item summary-total">
                        <span>Total</span>
                        <span>₹ {{ $total }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@include('Frontend.layout.footer')

</body>
</html>
