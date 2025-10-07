<?php
// ...
class LocationController extends Controller
{
    public function index()
    {
        // return view('locations.index', ['locations' => Location::all()]);
        return view('events.location', ['location_name' => 'Semua Lokasi']);
    }

    public function events($location)
    {
        // return view('events.location', ['events' => $location->events]);
        return view('events.location', ['location_name' => 'Balai Pemuda']);
    }
}