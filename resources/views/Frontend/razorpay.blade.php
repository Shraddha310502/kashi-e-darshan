<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    key: "{{ config('services.razorpay.key') }}",
    amount: "{{ $razorpayOrder['amount'] }}",
    currency: "INR",
    name: "Kashi E-Darshan",
    order_id: "{{ $razorpayOrder['id'] }}",
    handler: function (response) {
        window.location.href = "/payment-success?order={{ $order->id }}";
    }
};

var rzp = new Razorpay(options);
rzp.open();
</script>

</body>
</html>