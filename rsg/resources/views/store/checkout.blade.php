@extends('layouts.store', ['title' => 'Checkout Dashboard | RSG'])

@section('content')
<!-- Include Razorpay Checkout script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<div class="min-h-screen bg-[#fffdf7] py-12 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold font-serif text-[#111] mb-8 text-center" style="font-family: 'Cormorant Garamond', serif;">Checkout Dashboard</h1>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- LEFT COLUMN: Address & Payment -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- STEP 1: Shipping Address -->
                <div id="step-address" class="bg-white rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-[#f0f0f0] p-6 sm:p-8 transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-[#111]">1. Shipping Address</h2>
                        <button type="button" onclick="openAddressModal()" class="text-sm font-semibold text-[#8b6914] hover:text-[#755811]">Change Address</button>
                    </div>

                    <div id="current-address-display" class="bg-[#fafafa] border border-[#e0e0e0] rounded-lg p-5">
                        @if($address || session('checkout_address'))
                            @php 
                                $disp = session('checkout_address') ?? $address->toArray(); 
                                $name = $disp['customer_name'] ?? auth()->user()->name ?? '';
                                $email = $disp['email'] ?? auth()->user()->email ?? '';
                            @endphp
                            <p class="font-bold text-[#333] mb-1"><span id="disp-name">{{ $name }}</span></p>
                            <p class="text-[#555] text-sm mb-3">
                                <span id="disp-email">{{ $email }}</span> | <span id="disp-phone">{{ $disp['phone'] ?? '' }}</span>
                            </p>
                            <p class="text-[#555] text-sm leading-relaxed">
                                <span id="disp-line1">{{ $disp['address_line1'] ?? '' }}</span><br>
                                @if(!empty($disp['address_line2']))<span id="disp-line2">{{ $disp['address_line2'] }}</span><br>@endif
                                <span id="disp-city">{{ $disp['city'] ?? '' }}</span>, 
                                <span id="disp-state">{{ $disp['state'] ?? '' }}</span> - 
                                <span id="disp-zip">{{ $disp['postal_code'] ?? '' }}</span><br>
                                <span id="disp-country">{{ $disp['country'] ?? '' }}</span>
                            </p>
                            
                            <div class="mt-6">
                                <button type="button" onclick="confirmAddress()" class="w-full sm:w-auto px-8 py-3 bg-[#8b6914] text-white rounded-full font-semibold text-sm hover:bg-[#755811] transition-colors shadow-sm">
                                    Confirm & Continue to Payment
                                </button>
                            </div>
                        @else
                            <div class="text-center py-6">
                                <p class="text-[#777] mb-4">No shipping address found.</p>
                                <button type="button" onclick="openAddressModal()" class="px-6 py-2 border border-[#8b6914] text-[#8b6914] rounded-full font-semibold text-sm hover:bg-[#8b6914] hover:text-white transition-colors">
                                    Add Shipping Address
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- STEP 2: Payment Method (Hidden initially) -->
                <div id="step-payment" class="bg-white rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-[#f0f0f0] p-6 sm:p-8 opacity-50 pointer-events-none transition-all duration-300">
                    <h2 class="text-xl font-bold text-[#111] mb-6">2. Payment Method</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center p-4 border border-[#e0e0e0] rounded-lg cursor-pointer hover:border-[#8b6914] transition-colors has-[:checked]:border-[#8b6914] has-[:checked]:bg-[#fdfaf3]">
                            <input type="radio" name="payment_type" value="razorpay" class="h-4 w-4 text-[#8b6914] focus:ring-[#8b6914]" checked>
                            <div class="ml-4">
                                <span class="block font-semibold text-[#333]">Pay Online (Razorpay)</span>
                                <span class="block text-xs text-[#777] mt-1">UPI, Credit/Debit Cards, NetBanking</span>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-[#e0e0e0] rounded-lg cursor-pointer hover:border-[#8b6914] transition-colors has-[:checked]:border-[#8b6914] has-[:checked]:bg-[#fdfaf3]">
                            <input type="radio" name="payment_type" value="cod" class="h-4 w-4 text-[#8b6914] focus:ring-[#8b6914]">
                            <div class="ml-4">
                                <span class="block font-semibold text-[#333]">Cash on Delivery (COD)</span>
                                <span class="block text-xs text-[#777] mt-1">Pay when your order arrives</span>
                            </div>
                        </label>
                    </div>

                    <div class="mt-8">
                        <button type="button" id="btn-place-order" onclick="processOrder()" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-full shadow-sm text-sm font-semibold text-white bg-[#8b6914] hover:bg-[#755811] hover:-translate-y-0.5 transition-all duration-300">
                            <span>Place Order securely</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-[#f0f0f0] p-6 sm:p-8 sticky top-6">
                    <h2 class="text-xl font-bold text-[#111] mb-6">Order Summary</h2>
                    
                    <div class="flex items-center space-x-4 pb-6 border-b border-[#f0f0f0]">
                        <img src="{{ $checkoutData['image_url'] }}" alt="Product" class="w-20 h-20 object-cover rounded-md bg-[#fafafa]">
                        <div class="flex-1">
                            <h3 class="font-semibold text-[#333] line-clamp-2">{{ $checkoutData['product_name'] }}</h3>
                            @if($checkoutData['variant_name'])
                                <p class="text-xs text-[#777] mt-1">{{ $checkoutData['variant_name'] }}</p>
                            @endif
                            <p class="text-sm font-medium text-[#111] mt-2">Qty: {{ $checkoutData['quantity'] }} × ₹{{ number_format((float)$checkoutData['price'], 2) }}</p>
                        </div>
                    </div>

                    <div class="py-6 space-y-3 border-b border-[#f0f0f0]">
                        <div class="flex justify-between text-sm text-[#555]">
                            <span>Subtotal</span>
                            <span>₹{{ number_format((float)$checkoutData['subtotal'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-[#555]">
                            <span>Shipping</span>
                            <span class="text-green-600 font-medium">Free</span>
                        </div>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <span class="font-bold text-lg text-[#111]">Total</span>
                        <span class="font-bold text-2xl text-[#8b6914]">₹{{ number_format((float)$checkoutData['total'], 2) }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Background Overlay -->
<div id="addressModalOverlay" class="fixed inset-0 bg-black/50 z-40 hidden transition-opacity" onclick="closeAddressModal()"></div>

<!-- Change Address Modal -->
<div id="addressModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center p-6 border-b border-[#f0f0f0] sticky top-0 bg-white">
            <h3 class="text-xl font-bold text-[#111]">Shipping Details</h3>
            <button onclick="closeAddressModal()" class="text-[#999] hover:text-[#111] text-2xl leading-none">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="addressForm" onsubmit="submitAddress(event)" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">Full Name</label>
                        <input type="text" id="form-customer_name" name="customer_name" required value="{{ $name ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">Phone Number</label>
                        <input type="text" id="form-phone" name="phone" required value="{{ $disp['phone'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#333] mb-1">Email Address</label>
                        <input type="email" id="form-email" name="email" required value="{{ $email ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#333] mb-1">Address Line 1</label>
                        <input type="text" id="form-address_line1" name="address_line1" required value="{{ $disp['address_line1'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#333] mb-1">Address Line 2 (Optional)</label>
                        <input type="text" id="form-address_line2" name="address_line2" value="{{ $disp['address_line2'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">City</label>
                        <input type="text" id="form-city" name="city" required value="{{ $disp['city'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">State</label>
                        <input type="text" id="form-state" name="state" required value="{{ $disp['state'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">Postal / Zip Code</label>
                        <input type="text" id="form-postal_code" name="postal_code" required value="{{ $disp['postal_code'] ?? '' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#333] mb-1">Country</label>
                        <input type="text" id="form-country" name="country" required value="{{ $disp['country'] ?? 'India' }}" class="w-full px-3 py-2 border border-[#e0e0e0] rounded-md focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] outline-none">
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-[#f0f0f0] flex justify-end gap-3">
                    <button type="button" onclick="closeAddressModal()" class="px-5 py-2.5 rounded-full font-medium text-[#555] bg-[#f5f5f5] hover:bg-[#e0e0e0] transition-colors">Cancel</button>
                    <button type="submit" id="btn-save-address" class="px-6 py-2.5 rounded-full font-semibold text-white bg-[#8b6914] hover:bg-[#755811] transition-colors shadow-sm">Save & Use Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal Logic
    function openAddressModal() {
        document.getElementById('addressModalOverlay').classList.remove('hidden');
        document.getElementById('addressModal').classList.remove('hidden');
    }

    function closeAddressModal() {
        document.getElementById('addressModalOverlay').classList.add('hidden');
        document.getElementById('addressModal').classList.add('hidden');
    }

    // AJAX Address Submission
    async function submitAddress(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-save-address');
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Saving...';
        btn.disabled = true;

        const form = e.target;
        const formData = new FormData(form);

        try {
            const res = await fetch("{{ route('checkout.address.update') }}", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': formData.get('_token'),
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await res.json();
            
            if (res.ok && data.success) {
                // Check if display elements exist. If not (first time address), reload the page.
                const nameEl = document.getElementById('disp-name');
                if (!nameEl) {
                    window.location.reload();
                    return;
                }

                // Update display
                const a = data.address;
                nameEl.innerText = a.customer_name;
                document.getElementById('disp-email').innerText = a.email;
                document.getElementById('disp-phone').innerText = a.phone;
                document.getElementById('disp-line1').innerText = a.address_line1;
                if(document.getElementById('disp-line2')) {
                    document.getElementById('disp-line2').innerText = a.address_line2 || '';
                }
                document.getElementById('disp-city').innerText = a.city;
                document.getElementById('disp-state').innerText = a.state;
                document.getElementById('disp-zip').innerText = a.postal_code;
                document.getElementById('disp-country').innerText = a.country;
                
                // Close modal and automatically trigger confirm
                closeAddressModal();
                confirmAddress();
            } else {
                alert('Error saving address. Please check fields.');
            }
        } catch (err) {
            console.error(err);
            alert('Something went wrong.');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    // Address Confirmation (Step 1 -> Step 2)
    function confirmAddress() {
        const hasAddress = document.getElementById('disp-name').innerText.trim().length > 0;
        if (!hasAddress) {
            alert('Please add a shipping address first.');
            openAddressModal();
            return;
        }
        
        // Show payment section
        const paymentStep = document.getElementById('step-payment');
        paymentStep.classList.remove('opacity-50', 'pointer-events-none');
        
        // Highlight active step
        document.getElementById('step-address').classList.add('opacity-70');
        document.getElementById('step-address').querySelector('button[onclick="confirmAddress()"]').classList.add('hidden');
    }

    // AJAX Process Order & Razorpay
    async function processOrder() {
        const btn = document.getElementById('btn-place-order');
        btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...`;
        btn.disabled = true;

        const paymentMethod = document.querySelector('input[name="payment_type"]:checked').value;

        try {
            const res = await fetch("{{ route('checkout.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ payment_method: paymentMethod })
            });

            const data = await res.json();

            if (!res.ok) throw new Error(data.message || 'Server error');

            if (data.type === 'cod') {
                window.location.href = data.redirect_url;
            } else if (data.type === 'razorpay') {
                launchRazorpay(data);
            }

        } catch (err) {
            console.error(err);
            alert(err.message || 'Could not process order. Please try again.');
            btn.innerHTML = 'Place Order securely';
            btn.disabled = false;
        }
    }

    // Razorpay Integration
    function launchRazorpay(data) {
        var options = {
            "key": data.key,
            "amount": data.amount,
            "currency": "INR",
            "name": "RSG International",
            "description": "Purchase",
            "order_id": data.razorpay_order_id,
            "handler": function (response) {
                verifyPayment(response, data.order_id);
            },
            "prefill": {
                "name": data.customer_name,
                "email": data.email,
                "contact": data.phone
            },
            "theme": {
                "color": "#8b6914"
            },
            "modal": {
                "ondismiss": function(){
                    const btn = document.getElementById('btn-place-order');
                    btn.innerHTML = 'Place Order securely';
                    btn.disabled = false;
                }
            }
        };
        var rzp = new Razorpay(options);
        rzp.open();
    }

    async function verifyPayment(response, orderId) {
        const btn = document.getElementById('btn-place-order');
        btn.innerHTML = 'Verifying...';

        try {
            const res = await fetch("{{ route('checkout.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature,
                    order_id: orderId
                })
            });

            const data = await res.json();
            if (res.ok && data.success) {
                window.location.href = data.redirect_url;
            } else {
                alert('Payment verification failed.');
                window.location.reload();
            }
        } catch (err) {
            console.error(err);
            alert('Payment verification failed.');
            window.location.reload();
        }
    }
</script>
@endsection
