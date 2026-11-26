<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Process login
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            // Regenerate session after successful login
            $request->session()->regenerate();

            return redirect()->intended('/courses')
                ->with('success', 'Welcome back! You have logged in successfully.');
        }

        // Show error if login credentials are incorrect
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Process registration
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Create a new user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        // Log in the newly registered user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        return redirect('/courses')
            ->with('success', 'Welcome! Your account has been created successfully.');
    }

    // Process logout
    public function logout(Request $request): RedirectResponse
    {
        // Log out the authenticated user
        Auth::logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Generate a new CSRF token
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'You have logged out successfully.');
    }
}
