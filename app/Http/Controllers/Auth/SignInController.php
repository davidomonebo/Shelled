<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SignInRequest;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller
{
    public function get()
    {
        return view('app.auth.signin');
    }

    public function post(SignInRequest $request)
    {
        if (!Auth::attempt($request->validated()))
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);

        $request->session()->regenerate();
        if (Auth::user()->role === 'admin')
            return redirect()->route('admin.overview.index');

        return redirect()->route("main.home.index");
    }
}
