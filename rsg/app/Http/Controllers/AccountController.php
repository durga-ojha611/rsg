<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function dashboard(Request $request)
    {
        return view('account.dashboard', ['addresses' => $request->user()->addresses()->latest()->get()]);
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate(['address_type' => ['required', 'in:home,office,other'], 'first_name' => ['required', 'max:100'], 'last_name' => ['nullable', 'max:100'], 'phone' => ['required', 'max:24'], 'email' => ['nullable', 'email'], 'address_line_1' => ['required', 'max:255'], 'address_line_2' => ['nullable', 'max:255'], 'city' => ['required', 'max:100'], 'state' => ['required', 'max:100'], 'postal_code' => ['required', 'max:20'], 'landmark' => ['nullable', 'max:150'], 'is_default' => ['nullable', 'boolean']]);
        if ($request->boolean('is_default')) {
            $request->user()->addresses()->update(['is_default' => false]);
        } $request->user()->addresses()->create($data + ['country' => 'IN', 'is_default' => $request->boolean('is_default')]);

        return back()->with('success', 'Address saved.');
    }

    public function deleteAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }
}
