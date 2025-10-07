@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
        {{-- Event Header and Image --}}
        <div class="relative h-64 bg-cover bg-center" style="background-image: url('placeholder-event-banner.jpg');">
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-end p-8">
                <h1 class="text-4xl font-extrabold text-white">PESTIVAL SENI RUPA SURABAYA 2028 [cite: 54]</h1>
            </div>
        </div>
        
        <div class="p-8 grid grid-cols-3 gap-8">
            {{-- Main Content (Details) --}}
            <div class="col-span-2">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Deskripsi Event</h2>
                <p class="text-gray-600 mb-6">
                    Festival Seni Rupa Surabaya 2028 adalah ajang pameran seni terbesar di kota. Akan ada berbagai instalasi, workshop, dan pertunjukan langsung dari seniman lokal dan nasional.
                </p>

                <h3 class="text-xl font-bold text-gray-800 mb-3">Informasi Utama</h3>
                <div class="grid grid-cols-2 gap-4 text-gray-700 mb-6">
                    <div>
                        <p class="font-semibold">Tanggal:</p>
                        <p>20 - 22 Desember 2028</p>
                    </div>
                    <div>
                        <p class="font-semibold">Lokasi:</p>
                        <p>Balai Pemuda, Surabaya</p>
                    </div>
                    <div>
                        <p class="font-semibold">Kategori:</p>
                        <p>Seni & Budaya</p>
                    </div>
                    <div>
                        <p class="font-semibold">Organizer:</p>
                        <p class="text-blue-600">TenantXpo Creative [cite: 50]</p>
                    </div>
                </div>
                
                <h3 class="text-xl font-bold text-gray-800 mb-3">Reviews (245)</h3>
                <a href="{{ route('events.reviews', $event_id) }}" class="text-blue-600 hover:underline">Lihat semua ulasan</a>
            </div>

            {{-- Sidebar (Booking & Actions) --}}
            <div class="col-span-1">
                <div class="sticky top-8 bg-gray-50 p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-green-600 mb-4">GRATIS / Mulai dari Rp 50.000</h3>
                    
                    {{-- Action Button --}}
                    <a href="{{ route('booking.create', $event_id) }}" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-150 ease-in-out mb-3">
                        Pesan Tiket Sekarang
                    </a>
                    
                    {{-- Other Actions --}}
                    <div class="flex justify-between mt-4">
                        <button class="flex items-center text-gray-600 hover:text-blue-600">
                            {{-- Icon for Bookmark --}}
                            <span class="mr-1">⭐</span> Bookmark
                        </button>
                        <button class="flex items-center text-gray-600 hover:text-blue-600">
                            {{-- Icon for Share --}}
                            <span class="mr-1">📤</span> Bagikan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection