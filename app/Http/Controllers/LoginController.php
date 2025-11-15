<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class LoginController extends Controller
{
      public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // cari user
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username not found.');
        }

        // check password (plain text → kalau hashed ganti ke Hash::check)
        if ($user->password !== $request->password) {
            return back()->with('error', 'Wrong password.');
        }
        if (!$user->Active) {
            return back()->with('error', 'Your account is inactive!');
        }

        // set session
        session([
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $user->role
            ]
        ]);

        return redirect()->route('products.index');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login')->with('success', 'Logged out.');
    }
}
