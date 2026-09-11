<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class authController extends Controller
{
    /**
     * Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');


        if (Auth::attempt($credentials)) {

            // Regenerate session after login
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect('/admin/')->with(
                    'success',
                    'Admin login successful.'
                );
            }
            return redirect()->intended('/')->with(
                'success',
                'Login successful.'
            );
        }

        return back()
            ->withErrors([
                'email' => 'Invalid email or password.',
            ])
            ->withInput();
    }


    /**
     * Register
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',

            'last_name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'phone' => 'required|numeric',

            'password' => 'required|min:8|confirmed',
        ]);


        User::create([
            'first_name' => $request->first_name,

            'last_name' => $request->last_name,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => bcrypt($request->password),
        ]);


        return redirect('/login')->with(
            'success',
            'Registration successful. Please login.'
        );
    }


    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
}