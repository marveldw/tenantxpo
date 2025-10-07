<?php
// FILE: app/Http/Controllers/Auth/LoginController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

// FILE: app/Http/Controllers/Auth/RegisterController.php
// ... (Hanya perlu showRegistrationForm dan register)
// FILE: app/Http/Controllers/Auth/ForgotPasswordController.php
// ... (Hanya perlu showLinkRequestForm dan sendResetLinkEmail)
// FILE: app/Http/Controllers/Auth/ResetPasswordController.php
// ... (Hanya perlu showResetForm dan reset)
// FILE: app/Http/Controllers/Auth/VerificationController.php
// ... (Hanya perlu show, verify, dan resend)