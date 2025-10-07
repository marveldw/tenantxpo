<?php
// ...
class HistoryController extends Controller
{
    public function index()
    {
        return view('history.index');
    }

    public function attended()
    {
        // $events = Auth::user()->attendedEvents()->paginate(10);
        return view('history.attended', ['events' => []]);
    }

    public function created()
    {
        // $events = Auth::user()->createdEvents()->paginate(10);
        return view('history.created', ['events' => []]);
    }

    public function bookmarked()
    {
        // $events = Auth::user()->bookmarkedEvents()->paginate(10);
        return view('history.bookmarked', ['events' => []]);
    }
    
    // ... (registered, cancelled, destroy, clear)
}