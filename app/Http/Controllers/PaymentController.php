<?php
// ...
class PaymentController extends Controller
{
    public function process(Request $request)
    {
        // Memproses pembayaran dari form checkout
        return response()->json(['url' => 'http://payment-gateway.com/checkout/1']);
    }

    public function webhook(Request $request)
    {
        // Menerima notifikasi status dari payment gateway (penting!)
        // Update status Booking dan buat Ticket.
        // if ($request->status == 'paid') { ... }
        return response()->json(['status' => 'success']);
    }

    public function history()
    {
        // return view('payment.history', ['payments' => Auth::user()->payments]);
        return view('history.index'); // Menggunakan history.index untuk tampilan
    }
    
    // ... (callback, success, failed, pending, show, refund)
}