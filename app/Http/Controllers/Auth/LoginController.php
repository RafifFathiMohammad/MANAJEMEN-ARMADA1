<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // validate the form
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        // attempt to log in
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // regenerate session to prevent fixation
            $request->session()->regenerate();

            // redirect wherever you like
            return redirect()->intended('/main');
        }

        // back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}


