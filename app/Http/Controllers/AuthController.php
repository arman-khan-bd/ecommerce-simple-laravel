<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back to Admin Dashboard!');
            }

            return redirect()->route('home')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Secure password hashing
            'phone' => $request->phone,
            'address' => $request->address,
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Registration successful! Welcome to ApexMarket.');
    }

    // Show Setup Admin Account Form
    public function showAdminRegister()
    {
        $lockFile = storage_path('admin.lock');

        if (File::exists($lockFile)) {
            return view('auth.admin-locked');
        }

        return view('auth.admin-register');
    }

    // Process Admin Setup & Create Lock File
    public function createAdmin(Request $request)
    {
        $lockFile = storage_path('admin.lock');

        if (File::exists($lockFile)) {
            return redirect()->route('login')->with('error', 'Admin registration is disabled by system lock file.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'admin_secret_key' => ['required', 'string'],
        ]);

        if ($request->admin_secret_key !== 'APEX-ADMIN-SECRET-2026') {
            return back()->withErrors(['admin_secret_key' => 'Invalid Secret Security Key.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => true,
        ]);

        // Create lock file to permanently disable future admin registrations
        File::put($lockFile, 'Admin registration locked on ' . date('Y-m-d H:i:s') . ' for root admin: ' . $user->email);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Admin Account Created! Registration page has been locked.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
