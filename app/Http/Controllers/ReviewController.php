<?php
// ...
// Route prefix: events/{event}/reviews
class ReviewController extends Controller
{
    public function index($event)
    {
        // return view('events.reviews', ['reviews' => Event::findOrFail($event)->reviews]);
        return view('events.reviews', ['event_id' => $event]);
    }

    public function store(Request $request, $event)
    {
        // Review::create(['user_id' => Auth::id(), 'event_id' => $event, ...]);
        return back()->with('success', 'Review Anda telah terkirim!');
    }
    
    // ... (show, update, destroy, like, unlike, report)
}