<?php
// ...
class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function account()
    {
        return view('settings.account');
    }

    public function updateAccount(Request $request)
    {
        // Auth::user()->update($request->validated());
        return back()->with('success', 'Pengaturan akun diperbarui.');
    }
    
    public function payment()
    {
        return view('settings.payment');
    }
    
    public function notifications()
    {
        return view('settings.notifications');
    }

    // ... (privacy, updatePrivacy, updateNotifications, updateEmailPreferences, deleteAccount, updatePassword, enableTwoFactor, revokeSession, payment methods, security, data export, language, appearance)
}