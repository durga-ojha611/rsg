@extends('layouts.store', ['title' => 'Payment Processing'])

@section('content')
<div class="account" style="max-width: 600px; margin: 100px auto; text-align: center;">
    <h2>Processing Payment...</h2>
    <p>Please do not close this window.</p>
    
    <form action="{{ route('checkout.verify') }}" method="POST" id="razorpayForm">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="{{ $razorpayOrder['id'] }}">
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ env('RAZORPAY_KEY', 'rzp_test_xxx') }}",
        "amount": "{{ $order->total * 100 }}", 
        "currency": "INR",
        "name": "RSG International",
        "description": "Order {{ $order->order_number }}",
        "image": "https://rsgie.com/cdn/shop/files/rsg_international.png",
        "order_id": "{{ $razorpayOrder['id'] }}", 
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('razorpayForm').submit();
        },
        "prefill": {
            "name": "{{ $order->customer_name }}",
            "email": "{{ $order->email }}",
            "contact": "{{ $order->phone }}"
        },
        "theme": {
            "color": "#8b6914"
        },
        "modal": {
            "ondismiss": function(){
                alert('Payment cancelled');
                window.location.href = "/";
            }
        }
    };
    var rzp1 = new Razorpay(options);
    
    // Automatically open razorpay checkout on page load
    window.onload = function() {
        rzp1.open();
    };
</script>
@endsection
