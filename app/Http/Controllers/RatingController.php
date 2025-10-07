<?php
// ...
// Route prefix: rating/
class RatingController extends Controller
{
    public function create($event_id) // Dipanggil dari events/{event}/rating
    {
        return view('rating.create', ['event_id' => $event_id]);
    }

    public function store(Request $request, $event_id)
    {
        // Rating::updateOrCreate(['user_id' => Auth::id(), 'event_id' => $event_id], $request->all());
        return redirect()->route('history.attended')->with('success', 'Rating berhasil disimpan.');
    }

    public function index() // rating.index
    {
        // return view('rating.index', ['ratings' => Auth::user()->ratings]);
        return view('rating.index');
    }
    
    public function show($rating) // rating.show
    {
        return view('rating.show', ['rating_id' => $rating]);
    }
    
    // ... (edit, update, destroy)
}