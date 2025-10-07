<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles password reset link requests.
    |
    */

    /**
     * Display the form to request a password reset link.
     * Route: GET /forgot-password (name: password.request)
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        // This method returns the 'forgot-password' view.
        return view('auth.forgot-password');
    }

    /**
     * Send a reset link to the given user.
     * Route: POST /forgot-password (name: password.email)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // 1. Validate the email address
        $request->validate(['email' => 'required|email']);
        
        // 2. Implement logic to send the email (using Laravel's built-in trait or custom logic)
        // Example: $response = $this->broker()->sendResetLink($request->only('email'));
        
        // --- Dummy Logic for navigation ---
        // In a real app, you would redirect with success/error status.
        return back()->with('status', 'Kami telah mengirimkan tautan reset password ke email Anda!');
    }
}