<?php
// ...
class ReportController extends Controller
{
    public function reportEvent(Request $request, $event)
    {
        // Report::create(['user_id' => Auth::id(), 'reportable_type' => Event::class, 'reportable_id' => $event, ...]);
        return back()->with('success', 'Laporan Anda telah diterima dan akan ditinjau.');
    }

    public function reportUser(Request $request, $user)
    {
        // Report::create(['user_id' => Auth::id(), 'reportable_type' => User::class, 'reportable_id' => $user, ...]);
        return back()->with('success', 'Laporan Anda telah diterima dan akan ditinjau.');
    }
    
    public function myReports()
    {
        // return view('report.my', ['reports' => Auth::user()->reports()->paginate(10)]);
        return view('history.index'); // Menggunakan history.index untuk tampilan
    }
    // ... (reportReview)
}