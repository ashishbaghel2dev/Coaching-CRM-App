<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController    
{
    // Show Login Page
    public function showLogin()
    {
        // Prevent logged-in users from seeing login page
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }



    // Login Function
    public function login(Request $request)
    {

      
    
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Find user
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'User not found')->withInput();
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Wrong password')->withInput();
        }

        // Check status
        if ($user->status == 0) {
            return back()->with('error', 'Account blocked');
        }

        // ✅ Check role (IMPORTANT)
        if ($user->role !== 'admin') {
            return back()->with('error', 'Access denied. Admin only.');
        }

        // Login user
        Auth::login($user);

        // Prevent session fixation attack
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Login successful');
    }


    public function logout(Request $request)
    {
        Auth::logout();

        // Destroy session completely
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully');
    }
}
