<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SubscriberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        Subscriber::firstOrCreate(['email' => $request->email]);

        return redirect()->back()->with('success', 'Thank you for subscribing!');
    }
}
