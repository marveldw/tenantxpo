<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Event;
// use App\Http\Requests\EventStoreRequest;

class EventController extends Controller
{
    public function browse() // events.browse
    {
        // Logika untuk menampilkan semua event publik
        return view('events.index', ['events' => []]); 
    }
    
    public function publicShow($event_slug) // events.public.show
    {
        // $event = Event::where('slug', $event_slug)->where('status', 'published')->firstOrFail();
        return view('events.show', ['event' => (object)['title' => 'Sample Event']]);
    }

    public function index() // events.index
    {
        // Event yang dibuat/diikuti user
        return view('events.index', ['events' => []]);
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        // Event::create($request->validated());
        return redirect()->route('events.show', 1)->with('success', 'Event berhasil dibuat, menunggu persetujuan Admin.');
    }

    public function show($event)
    {
        // $event = Event::findOrFail($event);
        return view('events.show', ['event_id' => $event]);
    }

    public function edit($event)
    {
        // $event = Event::findOrFail($event);
        return view('events.edit', ['event_id' => $event]);
    }
    
    // ... (update, destroy, attendees, checkIn, bookmark, removeBookmark, register, unregister, publish, unpublish, dll.)
    // Logika metode lainnya sangat bergantung pada model dan Policy.
    public function attendees($event) { return view('events.attendees'); }
}