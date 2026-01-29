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

           <h2>🙏 Order Placed Successfully</h2>
<p>Thank you for your Chadhava. We will notify you soon.</p>
<a href="{{ url('/') }}">Go Home</a>

        </div>
    </div>
</div>

@include('Frontend.layout.footer')

</body>
</html>
