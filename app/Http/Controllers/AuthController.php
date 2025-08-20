<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auths.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:3',
        ]);

        $remember = !empty($request->remember);

        // Try to authenticate email + password only
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ], $remember)) {

            // Authenticated successfully, now check status
            $user = Auth::user();

            if ($user->status == 0) {
                Auth::logout(); // logout user immediately

                return redirect()->route('login')
                    ->with('error', 'Your account is block. Please contact support.');
            }

            // Active user
            if ($user->role->role_name === 'Admin') {
                return redirect()->route('dashboard')
                    ->with('success', 'Login successful!');
            } else {
                return redirect()->route('category.index')->with('success', 'Login successfully!');
            }
        }

        // Authentication failed (wrong email or password)
        return redirect()->route('login')
            ->with('error', 'Invalid email or password');
    }



    public function registerForm()
    {
        return view('auths.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'status' => 0,
            'role_id' => 0,
        ]);
        return redirect()->route('login')->with('success', 'Registration successful');
    }

    public function logout()
    {
        if (Auth::check()) {
            Auth::logout();
        }
        return redirect()->route('login')->with('success', 'Logout successful');
    }
}
