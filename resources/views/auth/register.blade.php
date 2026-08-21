@extends('layouts.store', ['title' => 'Register | RSG'])

@section('content')
<div class="min-h-screen bg-[#fffdf7] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-md w-full bg-white rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-[#f0f0f0] p-8">
        
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold font-serif text-[#111] mb-2" style="font-family: 'Cormorant Garamond', serif;">Create Account</h1>
            <p class="text-[#777] text-sm">Join RSG International to track your orders and save favorites.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-sm font-medium text-[#333] mb-2">Full Name</label>
                <div class="relative">
                    <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                        class="appearance-none block w-full px-4 py-3 border border-[#e0e0e0] rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] transition-colors sm:text-sm bg-[#fafafa] text-[#111] @error('name') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                        placeholder="John Doe">
                </div>
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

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

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-medium text-[#333] mb-2">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                        class="appearance-none block w-full px-4 py-3 border border-[#e0e0e0] rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] transition-colors sm:text-sm bg-[#fafafa] text-[#111] @error('password') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                        placeholder="••••••••">
                </div>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password Field -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#333] mb-2">Confirm Password</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                        class="appearance-none block w-full px-4 py-3 border border-[#e0e0e0] rounded-lg placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-[#8b6914] focus:border-[#8b6914] transition-colors sm:text-sm bg-[#fafafa] text-[#111]"
                        placeholder="••••••••">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-full shadow-sm text-sm font-semibold text-white bg-[#8b6914] hover:bg-[#755811] hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8b6914]">
                    CREATE ACCOUNT
                </button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="mt-8 text-center border-t border-[#f5f5f5] pt-6">
            <p class="text-sm text-[#777]">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-[#8b6914] hover:text-[#755811] transition-colors">
                    Sign in here
                </a>
            </p>
        </div>
        
    </div>
</div>
@endsection
