<?php
// ...
class TicketController extends Controller
{
    public function index()
    {
        // $tickets = Auth::user()->tickets()->latest()->paginate(10);
        return view('tickets.index', ['tickets' => []]);
    }

    public function show($ticket)
    {
        // $ticket = Ticket::findOrFail($ticket);
        return view('tickets.show', ['ticket_id' => $ticket]);
    }
    
    public function download($ticket)
    {
        // return response()->download($ticket->pdf_path);
        return response()->json(['message' => 'Tiket diunduh']);
    }

    // ... (generatePDF, qrCode, cancel, transfer, resend, verify, scanPage)
}