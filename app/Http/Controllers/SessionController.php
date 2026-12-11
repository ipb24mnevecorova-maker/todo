<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\Config\Exception\ValidationException;


use Illuminate\Auth\Middleware\RedirectIfAuthenticated;

RedirectIfAuthenticated::redirectUsing(fn ($request) => '/diary');

class SessionController extends Controller
{
    public function destroy()
    {
        Auth::logout();
        return redirect('/');
    }

    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        if(!Auth::attempt($validated)) {
            throw ValidationException::withMessages([
                'email' => 'Nepareizs e-pasts vai parole',
            ]);
        }

        $request->session()->regenerate();

        return redirect('/diary');
    }
}
