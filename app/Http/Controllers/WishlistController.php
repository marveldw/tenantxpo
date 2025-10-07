<?php
// ...
// Route prefix: wishlist/
class WishlistController extends Controller
{
    public function index()
    {
        // return view('history.bookmarked', ['events' => Auth::user()->wishlist]);
        return view('history.bookmarked'); // Arahkan ke view bookmarked
    }

    public function add($event)
    {
        // Auth::user()->wishlist()->attach($event);
        return back()->with('success', 'Event ditambahkan ke wishlist.');
    }
    
    // ... (remove, clear)
}