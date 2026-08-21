@extends('layouts.store', ['title' => 'Order Confirmation'])

@section('content')

<style>
    .conf-page {
        max-width: 1200px;
        margin: 40px auto 100px;
        padding: 0 20px;
        font-family: Inter, sans-serif;
    }
    .progress-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 50px;
        gap: 15px;
    }
    .step {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #888;
        font-size: 14px;
    }
    .step .circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: #fff;
    }
    .step.completed .circle {
        background: #4caf50;
    }
    .step.active .circle {
        background: #2a2a6a; /* matching the image's purple/blue for step 4, or var(--gold) */
    }
    .step.active {
        color: #111;
    }
    .step-line {
        height: 2px;
        width: 60px;
        background: #eee;
    }
    .step-line.completed {
        background: #4caf50;
    }

    .conf-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        align-items: start;
    }

    .box {
        background: #fff;
        border: 1px solid #eaeaea;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .success-banner {
        background: #eef8f0;
        padding: 25px 30px;
        display: flex;
        gap: 20px;
        align-items: flex-start;
        border-bottom: 1px solid #eaeaea;
    }
    .success-icon {
        width: 48px;
        height: 48px;
        background: #fff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4caf50;
        font-size: 24px;
        flex-shrink: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .success-banner h2 {
        margin: 0 0 10px;
        color: #1a202c;
        font-size: 20px;
    }
    .success-banner p {
        margin: 0;
        color: #666;
        font-size: 14px;
        line-height: 1.6;
    }

    .details-grid {
        padding: 30px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }
    .detail-item span {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    .detail-item b {
        display: block;
        font-size: 15px;
        color: #111;
    }

    .receipt-box {
        margin: 0 30px 30px;
        background: #f8f9fc;
        border: 1px solid #eef0f5;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
    }
    .receipt-box h3 {
        margin: 0 0 10px;
        font-size: 18px;
    }
    .receipt-box p {
        color: #777;
        font-size: 13px;
        margin-bottom: 25px;
    }
    .receipt-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        text-align: left;
    }
    .qr-placeholder {
        width: 100px;
        height: 100px;
        background: #fff;
        border: 1px dashed #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #999;
    }
    .receipt-action button {
        background: transparent;
        border: 1px solid #2a2a6a;
        color: #2a2a6a;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 15px;
    }

    .summary-box {
        padding: 30px;
    }
    .summary-box h3 {
        margin: 0 0 20px;
        font-size: 18px;
    }
    .dates-box {
        border: 1px solid #eaeaea;
        border-radius: 6px;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .dates-box span {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 5px;
        font-weight: 600;
    }
    .dates-box b {
        font-size: 14px;
        display: block;
    }
    
    .price-list {
        margin: 30px 0;
    }
    .price-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
        color: #333;
    }
    .price-item.total {
        font-size: 18px;
        font-weight: 700;
        color: #4caf50;
        margin-top: 20px;
        border-top: 1px solid #eaeaea;
        padding-top: 20px;
    }

    .btn-download {
        background: #55b778;
        color: #fff;
        border: 0;
        width: 100%;
        padding: 16px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        text-align: center;
        display: block;
    }
    .btn-download:hover {
        background: #469a63;
    }

    @media(max-width: 900px) {
        .conf-layout {
            grid-template-columns: 1fr;
        }
        .progress-bar {
            display: none;
        }
    }
</style>

<div class="conf-page">
    
    <div class="progress-bar">
        <div class="step completed"><div class="circle">✓</div> Cart</div>
        <div class="step-line completed"></div>
        <div class="step completed"><div class="circle">✓</div> Details</div>
        <div class="step-line completed"></div>
        <div class="step completed"><div class="circle">✓</div> Payment</div>
        <div class="step-line completed"></div>
        <div class="step active"><div class="circle" style="background:#2a2a6a;">4</div> Confirmation</div>
    </div>

    <div class="conf-layout">
        <div class="box">
            <div class="success-banner">
                <div class="success-icon">✓</div>
                <div>
                    <h2>Your order is confirmed</h2>
                    <p>Thank you for shopping with RSG International Embroidery. Your order has been placed successfully and is now being processed. We will send you an email confirmation shortly.</p>
                </div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span>Customer Name</span>
                    <b>{{ $order->customer_name }}</b>
                </div>
                <div class="detail-item">
                    <span>Order Date</span>
                    <b>{{ $order->created_at->format('D, d M Y') }}<br>at {{ $order->created_at->format('H:i') }}</b>
                </div>
                <div class="detail-item">
                    <span>Email Address</span>
                    <b>{{ $order->email }}</b>
                </div>
                <div class="detail-item">
                    <span>Phone Number</span>
                    <b>{{ $order->phone }}</b>
                </div>
                <div class="detail-item">
                    <span>Order Number</span>
                    <b>#{{ $order->order_number }}</b>
                </div>
                <div class="detail-item">
                    <span>Shipping To</span>
                    <b>{{ $order->shipping_city }}, {{ $order->shipping_state }}</b>
                </div>
            </div>

            <div class="receipt-box">
                <h3>Order Receipt</h3>
                <p>Keep this receipt handy for any future inquiries regarding your custom embroidery order.</p>
                <div class="receipt-content">
                    <div class="qr-placeholder">QR CODE</div>
                    <div class="receipt-action">
                        <b style="display:block; margin-bottom:5px;">{{ $order->items->first()->product_name }}</b>
                        <span style="font-size:13px; color:#666;">Quantity: {{ $order->items->first()->quantity }}</span>
                        <button type="button" onclick="window.print()">Download Receipt</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="box summary-box">
            <h3>Order Summary</h3>
            <div class="dates-box">
                <div>
                    <span>Order Date</span>
                    <b>{{ $order->created_at->format('D, d M Y') }}</b>
                </div>
                <div>
                    <span>Status</span>
                    <b style="color: #4caf50; text-transform:uppercase;">{{ $order->status }}</b>
                </div>
            </div>
            
            <p style="font-size:13px; color:#666; margin-bottom:20px;">
                You selected:<br>
                <b style="color:#2a2a6a; display:block; margin-top:5px; font-size:14px;">{{ $order->items->first()->product_name }}</b>
            </p>

            <h3 style="margin-top:30px;">Your price summary</h3>
            <div class="price-list">
                <div class="price-item">
                    <span>Subtotal:</span>
                    <b>₹{{ number_format($order->subtotal, 2) }}</b>
                </div>
                <div class="price-item">
                    <span>Discount:</span>
                    <b>₹{{ number_format($order->discount, 2) }}</b>
                </div>
                <div class="price-item">
                    <span>Tax (GST):</span>
                    <b>₹{{ number_format($order->tax, 2) }}</b>
                </div>
                <div class="price-item total">
                    <span>Total Price</span>
                    <span>₹{{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            <button class="btn-download" onclick="window.print()">Download Invoice</button>
            <p style="text-align:center; font-size:11px; color:#999; margin-top:15px;">RSG International Embroidery</p>
        </div>
    </div>
</div>

@endsection
