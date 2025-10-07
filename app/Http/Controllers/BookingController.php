<?php
// ...
class BookingController extends Controller
{
    public function create($event) // booking.create
    {
        return view('booking.create', ['event_id' => $event]);
    }

    public function store(Request $request, $event) // booking.store
    {
        // $booking = Booking::create(['event_id' => $event, 'user_id' => Auth::id(), 'status' => 'pending', ...]);
        return redirect()->route('booking.payment', 1);
    }

    public function payment($booking) // booking.payment
    {
        return view('booking.payment', ['booking_id' => $booking]);
    }

    public function processPayment(Request $request, $booking) // booking.payment.process
    {
        // Logika integrasi Payment Gateway
        // Redirect ke halaman pihak ketiga atau langsung ke confirmation jika instant.
        return redirect()->route('booking.confirmation', $booking);
    }

    public function confirmation($booking) // booking.confirmation
    {
        return view('booking.confirmation', ['booking_id' => $booking]);
    }
    
    // ... (summary, cancel, invoice, downloadInvoice)
}