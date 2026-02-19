<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function login()
    {
        $pageConfigs = [
            'myLayout' => 'blank',
            'myTheme' => 'dark',
        ];
        return view('content.authentications.auth-login-basic', ['pageConfigs' => $pageConfigs]);
    }

    public function processLogin(Request $request)
{
    // ✅ Validate input
    $validated = $request->validate([
        'email' => 'required|email|max:255',
        'password' => 'required|string|min:6',
    ]);
    

    // ✅ Prepare credentials
    $credentials = [
        'email' => $validated['email'],
        'password' => $validated['password'],
    ];

    // ✅ Attempt login
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()
            ->intended(route('dasboard'))
            ->with('success', 'Welcome back!');
    }
    

    // ❌ Invalid credentials
    return back()
        ->withInput($request->only('email'))
        ->withErrors(['email' => 'Invalid email or password.']);
}


public function logout(Request $request)
    {
        Auth::logout();

        // Session invalidate + CSRF token regenerate for security
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

     
}
