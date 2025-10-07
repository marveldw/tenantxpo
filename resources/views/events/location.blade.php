@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Event di Lokasi: Balai Pemuda</h2>
    
    <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
        <p class="text-gray-600">Ditemukan 5 event yang akan diselenggarakan di lokasi ini dalam 6 bulan ke depan.</p>
    </div>

    {{-- Event Card Grid (Reuse component event-card.blade.php) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Repeatable Event Card Component --}}
        {{-- ... Cards content here ... --}}
        <div class="p-4 bg-gray-50 rounded-lg">Event 1: PESTIVAL SENI RUPA</div>
        <div class="p-4 bg-gray-50 rounded-lg">Event 2: Konferensi Teknologi</div>
    </div>
</div>
@endsection