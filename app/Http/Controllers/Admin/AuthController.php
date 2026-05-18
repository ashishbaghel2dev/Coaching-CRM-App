<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController    
{
    // Show Login Page
    public function showLogin()
    {
        // Prevent logged-in users from seeing login page
        if (Auth::check()) {
            if (Auth::user()->role === 'teacher') {
                return redirect()->route('teacher.dashboard');
            }

            if (Auth::user()->role === 'student') {
                return redirect()->route('student.dashboard');
            }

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

        if (! in_array($user->role, ['admin', 'student', 'teacher'])) {
            return back()->with('error', 'Access denied.');
        }

        // Login user
        Auth::login($user);

        // Prevent session fixation attack
        $request->session()->regenerate();

        if ($user->role === 'student') {
            return redirect()->route('student.dashboard')->with('success', 'Login successful');
        }

        if ($user->role === 'teacher') {
            return redirect()->route('teacher.dashboard')->with('success', 'Login successful');
        }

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

    public function editProfile()
    {
        return view('admin.profile.edit', [
            'admin' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($admin->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $admin->update($validated);

        return back()->with('success', 'Profile details updated successfully');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $admin->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success', 'Password updated successfully');
    }
}
