@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Detail Promosi</h2>
    <h3 class="text-xl text-indigo-600 mb-6">Banner Homepage (Premium)</h3>
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="p-4 bg-indigo-50 rounded-lg">
                <p class="text-sm font-semibold text-gray-600">Total Biaya</p>
                <p class="text-2xl font-bold text-indigo-800">Rp 500.000</p>
            </div>
            <div class="p-4 bg-indigo-50 rounded-lg">
                <p class="text-sm font-semibold text-gray-600">Impressions (Tayangan)</p>
                <p class="text-2xl font-bold text-indigo-800">15,000</p>
            </div>
            <div class="p-4 bg-indigo-50 rounded-lg">
                <p class="text-sm font-semibold text-gray-600">Click-Through Rate (CTR)</p>
                <p class="text-2xl font-bold text-indigo-800">1.2%</p>
            </div>
        </div>

        <h4 class="text-xl font-semibold text-gray-800 mb-3">Jadwal & Status</h4>
        <div class="grid grid-cols-2 gap-4 text-gray-700 mb-6">
            <div><span class="font-semibold">Event Target:</span> PESTIVAL SENI RUPA</div>
            <div><span class="font-semibold">Status:</span> <span class="text-green-600 font-bold">Aktif</span></div>
            <div><span class="font-semibold">Mulai:</span> 1 Okt 2025</div>
            <div><span class="font-semibold">Selesai:</span> 10 Okt 2025</div>
        </div>
        
        <div class="flex justify-end space-x-3 border-t pt-4">
            <a href="{{ route('promosi.edit', 1) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg">
                Edit Promosi
            </a>
            <button class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg">
                Hentikan Campaign
            </button>
        </div>
    </div>
</div>
@endsection