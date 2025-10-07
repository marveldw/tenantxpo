<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function welcome()
    {
        return view('static.welcome');
    }

    public function about()
    {
        return view('static.about');
    }

    public function help()
    {
        return view('static.help');
    }

    public function contact()
    {
        return view('static.contact');
    }

    public function sendContactMessage(Request $request)
    {
        // Logic to validate and send contact email
        $request->validate(['name' => 'required', 'email' => 'required|email', 'message' => 'required']);
        // Mail::to('admin@tenantxpo.com')->send(new ContactMessage($request->all()));

        return back()->with('success', 'Pesan Anda telah terkirim!');
    }

    public function terms()
    {
        return view('static.terms');
    }

    public function privacy()
    {
        return view('static.privacy');
    }

    public function faq()
    {
        return view('static.faq');
    }
}