@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Hasil Pencarian untuk: "<span class="text-blue-600">Seni Rupa</span>"</h2>
    
    <p class="text-gray-600 mb-8">Ditemukan 12 Event, 5 Organizer, dan 2 Promosi terkait.</p>

    {{-- Tabs/Filter for Search Results --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <a href="#" class="border-b-2 border-blue-600 text-blue-600 py-3 font-medium text-sm">Event (12)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Organizer (5)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Lainnya (2)</a>
        </nav>
    </div>

    {{-- Event Results Grid (Using Event Card Component) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Event Card 1 (Placeholder) --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- content from event-card.blade.php --}}
            <p class="p-4">PESTIVAL SENI RUPA SURABAYA</p>
        </div>
        {{-- Event Card 2 (Placeholder) --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
             {{-- content from event-card.blade.php --}}
            <p class="p-4">Pameran Seni Kontemporer</p>
        </div>
        {{-- ... and so on ... --}}
    </div>
</div>
@endsection