<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show splash screen
    public function showSplash()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('auth.splash', compact('settings'));
    }

    // Show login form
    public function showLogin()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('auth.login', compact('settings'));
    }

    // Show signup form
    public function showSignup()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('auth.signup', compact('settings'));
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            User::where('id', Auth::id())->update(['last_login_at' => now()]);
            return redirect()->intended('/dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    // Handle registration (auto‑creates guest profile)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        // Create user – role is always 'guest'
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'guest',
        ]);

        // Create a corresponding guest profile
        $nameParts = explode(' ', $user->name, 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';

        Guest::create([
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $user->email,
            'is_vip'     => false,
        ]);

        Auth::login($user);
        return redirect('/dashboard');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}