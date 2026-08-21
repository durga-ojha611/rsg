<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Transaction;
use App\Models\Address;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Step 0: Capture Product Form (POST)
     */
    public function init(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id',
            'image' => 'nullable|image',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::findOrFail($request->variant_id) : null;
        
        $price = $variant ? $variant->price : $product->price;
        $quantity = $request->quantity;
        $subtotal = $price * $quantity;
        
        // Handle image upload if any
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads', 'public');
        }

        // Store checkout data in session for the dashboard
        $checkoutData = [
            'product_id' => $product->id,
            'variant_id' => $variant ? $variant->id : null,
            'product_name' => $product->name,
            'variant_name' => $variant ? $variant->attributeValues->pluck('value')->implode(' / ') : null,
            'price' => $price,
            'quantity' => $quantity,
            'image_path' => $imagePath,
            'image_url' => $product->images->first() ? $product->images->first()->path : '/placeholder.jpg',
            'subtotal' => $subtotal,
            'tax' => 0,
            'total' => $subtotal, // simplified for now
        ];

        session()->put('checkout_data', $checkoutData);

        return redirect()->route('checkout.dashboard', $product->slug);
    }

    /**
     * Step 1: Render the Multi-step Dashboard (GET)
     */
    public function showDashboard($slug)
    {
        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('products.show', $slug)->with('error', 'Checkout session expired. Please try again.');
        }

        $address = null;
        if (Auth::check()) {
            $address = Auth::user()->addresses()->where('is_default', true)->first() 
                ?? Auth::user()->addresses()->first();
        }

        return view('store.checkout', compact('checkoutData', 'address'));
    }

    /**
     * Step 1b: Update Address via AJAX (POST)
     */
    public function updateAddress(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'phone' => 'required',
            'customer_name' => 'required',
            'address_line1' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal_code' => 'required',
            'country' => 'required',
        ]);

        // If user is logged in, save it to their profile
        if (Auth::check()) {
            $address = Address::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'is_default' => true,
                ],
                [
                    'phone' => $request->phone,
                    'address_line1' => $request->address_line1,
                    'address_line2' => $request->address_line2,
                    'city' => $request->city,
                    'state' => $request->state,
                    'postal_code' => $request->postal_code,
                    'country' => $request->country,
                ]
            );

            // Also update the user's name/email if they changed it
            Auth::user()->update([
                'name' => $request->customer_name,
                'email' => $request->email,
            ]);
        }

        // Save the confirmed address to session so guest checkout works too
        session()->put('checkout_address', $request->all());

        return response()->json([
            'success' => true,
            'address' => $request->all(),
            'message' => 'Address confirmed'
        ]);
    }

    /**
     * Step 2 & 3: Process Order & Payment Method (POST)
     */
    public function process(Request $request)
    {
        $checkoutData = session('checkout_data');
        $addressData = session('checkout_address');

        if (!$checkoutData || !$addressData) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please refresh the page.'], 400);
        }

        $request->validate([
            'payment_method' => 'required|in:razorpay,cod'
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'email' => $addressData['email'],
            'phone' => $addressData['phone'],
            'customer_name' => $addressData['customer_name'],
            'subtotal' => $checkoutData['subtotal'],
            'tax' => $checkoutData['tax'],
            'total' => $checkoutData['total'],
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'shipping_address_line1' => $addressData['address_line1'],
            'shipping_address_line2' => $addressData['address_line2'] ?? null,
            'shipping_city' => $addressData['city'],
            'shipping_state' => $addressData['state'],
            'shipping_postal_code' => $addressData['postal_code'],
            'shipping_country' => $addressData['country'],
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $checkoutData['product_id'],
            'product_variant_id' => $checkoutData['variant_id'],
            'product_name' => $checkoutData['product_name'],
            'variant_name' => $checkoutData['variant_name'],
            'price' => $checkoutData['price'],
            'quantity' => $checkoutData['quantity'],
            'uploaded_image' => $checkoutData['image_path'],
        ]);

        if ($request->payment_method === 'cod') {
            $order->update(['status' => 'processing']);
            session()->forget(['checkout_data', 'checkout_address']);
            
            return response()->json([
                'success' => true,
                'type' => 'cod',
                'redirect_url' => route('checkout.confirmation', $order->id)
            ]);
        }

        // Razorpay Payment Integration
        try {
            $api = new Api(env('RAZORPAY_KEY', 'rzp_test_xxx'), env('RAZORPAY_SECRET', 'secret'));
            $razorpayOrder = $api->order->create([
                'receipt' => (string) $order->id,
                'amount' => $order->total * 100, // in paise
                'currency' => 'INR',
                'payment_capture' => 1
            ]);

            Transaction::create([
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $order->total,
                'payment_method' => 'razorpay'
            ]);

            session()->forget(['checkout_data', 'checkout_address']);

            return response()->json([
                'success' => true,
                'type' => 'razorpay',
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $order->total * 100,
                'key' => env('RAZORPAY_KEY'),
                'customer_name' => $addressData['customer_name'],
                'email' => $addressData['email'],
                'phone' => $addressData['phone'],
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Could not initialize payment: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Step 4: Razorpay Callback Verify (POST)
     */
    public function verifyRazorpay(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
            'order_id' => 'required|exists:orders,id',
        ]);

        $api = new Api(env('RAZORPAY_KEY', 'rzp_test_xxx'), env('RAZORPAY_SECRET', 'secret'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::findOrFail($request->order_id);
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing'
            ]);

            $transaction = Transaction::where('razorpay_order_id', $request->razorpay_order_id)->first();
            if ($transaction) {
                $transaction->update([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                    'status' => 'successful'
                ]);
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('checkout.confirmation', $order->id)
            ]);
            
        } catch (\Exception $e) {
            $order = Order::findOrFail($request->order_id);
            $order->update(['payment_status' => 'failed']);
            
            $transaction = Transaction::where('razorpay_order_id', $request->razorpay_order_id)->first();
            if ($transaction) {
                $transaction->update(['status' => 'failed']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment failed verification.'
            ], 400);
        }
    }

    public function confirmation(Order $order)
    {
        return view('store.confirmation', compact('order'));
    }
}
