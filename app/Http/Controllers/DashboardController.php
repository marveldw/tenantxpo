<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use App\Models\Event;

class DashboardController extends Controller
{
    public function index()
    {
        // Data rekap event yang diikuti, rating, dll.
        $stats = $this->stats(); 
        $upcomingEvents = $this->upcomingEvents();

        return view('dashboard.index', compact('stats', 'upcomingEvents'));
    }

    public function stats()
    {
        // Logika untuk mengambil statistik kunci pengguna
        return [
            'attended' => 12, // User::find(Auth::id())->attendedEvents()->count()
            'bookmarked' => 20, // User::find(Auth::id())->bookmarkedEvents()->count()
            'completion_rate' => 85,
        ];
    }

    public function upcomingEvents()
    {
        // Logika untuk mengambil event yang akan datang
        // return Event::whereIn('id', User::find(Auth::id())->attendedEvents->pluck('id'))
        //             ->where('start_date', '>=', now())->limit(3)->get();
        return [];
    }
}