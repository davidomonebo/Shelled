<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->orderBy('is_default', 'desc')->orderBy('created_at', 'desc')->get();
        return view('app.profile.manage-addresses', compact('addresses'));
    }

    public function create(Request $request)
    {
        return view('app.profile.create-address');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'is_default' => 'boolean',
        ]);

        DB::transaction(function () use ($request) {
            if ($request->is_default) {
                // Unset other default addresses
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $request->user()->addresses()->create([
                'name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'is_default' => $request->is_default ?? false,
            ]);
        });

        return redirect($request->input('back_url', route('profile.addresses.index')))
            ->with('success', 'Address added successfully.');
    }

    public function edit(Request $request, Address $address)
    {
        // Ensure address belongs to user
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('app.profile.edit-address', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        // Ensure address belongs to user
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'is_default' => 'boolean',
        ]);

        DB::transaction(function () use ($request, $address) {
            if ($request->is_default) {
                // Unset other default addresses
                $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update([
                'name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'is_default' => $request->is_default ?? false,
            ]);
        });

        return redirect()->route('profile.addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    public function destroy(Request $request, Address $address)
    {
        // Ensure address belongs to user
        if ($address->user_id !== $request->user()->id) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('profile.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }
}
