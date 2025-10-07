<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\User;
// use App\Models\Event;
// use App\Models\Report;

// Middleware 'admin' diasumsikan sudah ada di Route
class AdminController extends Controller
{
    public function index() // admin.dashboard
    {
        return view('admin.dashboard');
    }

    // ================== USER MANAGEMENT ==================
    public function users() // admin.users.index
    {
        // $users = User::paginate(20);
        return view('admin.users.index', ['users' => []]);
    }

    public function showUser($user) // admin.users.show
    {
        // $user = User::findOrFail($user);
        return view('admin.users.show', ['user_id' => $user]);
    }
    
    public function banUser($user)
    {
        // User::findOrFail($user)->update(['is_banned' => true]);
        return back()->with('success', 'Pengguna berhasil diblokir.');
    }

    // ================== EVENT MANAGEMENT ==================
    public function events() // admin.events.index
    {
        return view('admin.events.index', ['events' => []]);
    }
    
    public function pendingEvents()
    {
        return view('admin.events.index', ['events' => []]);
    }

    public function showEvent($event) // admin.events.show
    {
        return view('admin.events.show', ['event_id' => $event]);
    }

    public function approveEvent($event)
    {
        // Event::findOrFail($event)->update(['status' => 'approved']);
        return back()->with('success', 'Event disetujui dan diterbitkan.');
    }

    // ================== REPORTS ==================
    public function reports() // admin.reports.index
    {
        // $reports = Report::where('status', 'pending')->paginate(10);
        return view('admin.reports.index', ['reports' => []]);
    }

    public function showReport($report) // admin.reports.show
    {
        return view('admin.reports.show', ['report_id' => $report]);
    }

    public function resolveReport($report)
    {
        // Report::findOrFail($report)->update(['status' => 'resolved']);
        return back()->with('success', 'Laporan diselesaikan.');
    }

    // ================== SYSTEM & ANALYTICS ==================
    public function analytics() // admin.analytics.index
    {
        return view('admin.analytics');
    }

    public function settings() // admin.settings.index
    {
        return view('admin.settings.index');
    }
    
    public function supportTickets() // admin.support.index
    {
        return view('admin.support.index');
    }
    
    // ... (Semua 100+ metode admin lainnya: payouts, reviews, categories, logs, emails, security, maintenance, dll.)
}