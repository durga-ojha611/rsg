@extends('layouts.store', ['title' => 'Forgot Password | RSG'])

@section('content')
<div class="min-h-screen bg-[#fffdf7] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-md w-full bg-white rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-[#f0f0f0] p-8">
        
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold font-serif text-[#111] mb-2" style="font-family: 'Cormorant Garamond', serif;">Reset Password</h1>
            <p class="text-[#777] text-sm">Enter your email address and we'll send you a link to reset your password.</p>
        </div>

        @if (session('status'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline text-sm">{{ session('status') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-medium text-[#333] mb-2">Email Address</label>
                <div class="relative">
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        class="appearance-none block w-full px-4 py-3 border border-[#e0e0e0] rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] transition-colors sm:text-sm bg-[#fafafa] text-[#111] @error('email') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                        placeholder="you@example.com">
                </div>
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-full shadow-sm text-sm font-semibold text-white bg-[#8b6914] hover:bg-[#755811] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8b6914]">
                    EMAIL PASSWORD RESET LINK
                </button>
            </div>
        </form>

        <!-- Back to Login Link -->
        <div class="mt-8 text-center border-t border-[#f5f5f5] pt-6">
            <p class="text-sm text-[#777]">
                Remember your password?
                <a href="{{ route('login') }}" class="font-medium text-[#8b6914] hover:text-[#755811] transition-colors">
                    Back to login
                </a>
            </p>
        </div>
        
    </div>
</div>
@endsection
