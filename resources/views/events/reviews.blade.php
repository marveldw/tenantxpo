@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Semua Ulasan Event</h2>
    <h3 class="text-xl text-blue-600 mb-6">PESTIVAL SENI RUPA SURABAYA 2028</h3>

    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="mb-6 pb-4 border-b border-gray-200 flex items-center space-x-6">
            <span class="text-5xl font-extrabold text-blue-600">4.7</span>
            <div>
                <span class="text-yellow-500 text-2xl">★★★★★</span>
                <p class="text-gray-500">Berdasarkan 245 ulasan</p>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Review Item 1 --}}
            <div class="border-b pb-4">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="text-lg font-bold">User A</span>
                    <span class="text-yellow-500 text-base">★★★★★</span>
                </div>
                <p class="text-gray-700 italic">"Pamerannya sangat memukau, area Balai Pemuda diatur dengan indah. Sukses selalu TenantXpo!"</p>
                <p class="text-xs text-gray-400 mt-2">2 hari yang lalu</p>
            </div>
            
            {{-- Review Item 2 --}}
            <div class="border-b pb-4">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="text-lg font-bold">Organizer B</span>
                    <span class="text-yellow-500 text-base">★★★★☆</span>
                </div>
                <p class="text-gray-700 italic">"Secara keseluruhan bagus, namun antrian masuk sedikit panjang. Perlu perbaikan di manajemen tiket."</p>
                <p class="text-xs text-gray-400 mt-2">1 minggu yang lalu</p>
            </div>

            {{-- ... More reviews ... --}}
        </div>
    </div>
</div>
@endsection