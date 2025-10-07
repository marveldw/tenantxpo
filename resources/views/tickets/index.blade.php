@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Tiket Saya</h2>
    
    {{-- Tabs/Filter for Ticket Status --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <a href="#" class="border-b-2 border-blue-600 text-blue-600 py-3 font-medium text-sm">Akan Datang (3)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Selesai (10)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Dibatalkan (1)</a>
        </nav>
    </div>

    {{-- Ticket List --}}
    <div class="space-y-6">
        
        {{-- Ticket Card 1 (Akan Datang) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-6 border-l-4 border-blue-600">
            <div class="flex-shrink-0">
                <div class="w-20 h-20 bg-gray-200 rounded-lg flex flex-col items-center justify-center text-center">
                    <p class="text-sm font-bold text-blue-800">20</p>
                    <p class="text-xs text-gray-500">DES</p>
                </div>
            </div>
            <div class="flex-grow">
                <p class="text-xs font-medium text-blue-600">Event Seni & Budaya</p>
                <h3 class="text-xl font-bold text-gray-800 truncate">PESTIVAL SENI RUPA SURABAYA 2028</h3>
                <p class="text-sm text-gray-500 mt-1">1 Tiket Reguler | Balai Pemuda</p>
            </div>
            <div class="text-right">
                <span class="text-sm font-semibold text-white bg-green-500 px-3 py-1 rounded-full">Aktif</span>
                <a href="{{ route('tickets.show', 1) }}" class="mt-2 block text-blue-600 hover:underline text-sm">Lihat Tiket &rarr;</a>
            </div>
        </div>

        {{-- Ticket Card 2 (Selesai) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-6 border-l-4 border-gray-400 opacity-70">
            <div class="flex-shrink-0">
                <div class="w-20 h-20 bg-gray-200 rounded-lg flex flex-col items-center justify-center text-center">
                    <p class="text-sm font-bold text-gray-800">10</p>
                    <p class="text-xs text-gray-500">AGU</p>
                </div>
            </div>
            <div class="flex-grow">
                <p class="text-xs font-medium text-gray-600">Event Musik</p>
                <h3 class="text-xl font-bold text-gray-800 truncate">Konser Malam Penuh Bintang</h3>
                <p class="text-sm text-gray-500 mt-1">2 Tiket VIP | Grand City Hall</p>
            </div>
            <div class="text-right">
                <span class="text-sm font-semibold text-white bg-gray-500 px-3 py-1 rounded-full">Selesai</span>
                <a href="{{ route('rating.create', ['event_id' => 2]) }}" class="mt-2 block text-yellow-600 hover:underline text-sm">Beri Rating &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection