@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Jelajahi Semua Event</h2>
    
    {{-- Search and Filter Bar --}}
    <div class="bg-white p-4 rounded-xl shadow-lg mb-6 flex space-x-4">
        <input type="text" placeholder="Cari event, lokasi, atau kategori..." class="flex-grow px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        <select class="px-4 py-2 border border-gray-300 rounded-lg">
            <option>Semua Kategori</option>
            <option>Seni & Budaya</option>
            <option>Musik</option>
            <option>Olahraga</option>
        </select>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition duration-150">Cari</button>
    </div>

    {{-- Event Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Repeatable Event Card Component --}}
        @for ($i = 0; $i < 8; $i++)
            {{-- This card mimics event-card.blade.php component usage --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <div class="h-40 bg-cover bg-center" style="background-image: url('placeholder-event-{{ $i }}.jpg');"></div>
                <div class="p-4">
                    <span class="text-xs font-semibold text-white bg-indigo-500 px-2 py-1 rounded-full absolute -mt-4 ml-2">GRATIS</span>
                    <h3 class="text-lg font-bold text-gray-800 mt-2 truncate">Nama Event PESTIVAL SERU SBY {{ $i + 1 }}</h3>
                    <p class="text-sm text-gray-500 mb-3">25 Okt 2025 | Balai Pemuda</p>
                    <div class="flex justify-between items-center">
                        <span class="text-base font-semibold text-blue-600">Lihat Detail</span>
                        <a href="{{ route('events.show', $i) }}" class="text-blue-600 hover:text-blue-800">
                            {{-- Icon for arrow right --}}
                            &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endfor

    </div>

    {{-- Pagination (Placeholder) --}}
    <div class="mt-8 flex justify-center">
        <nav class="flex space-x-2">
            {{-- Pagination links --}}
        </nav>
    </div>
</div>
@endsection