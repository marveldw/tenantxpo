@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-2xl p-8">
        <div class="flex items-center space-x-6 border-b pb-6 mb-6">
            {{-- User Avatar --}}
            <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-4xl text-gray-600">
                JD
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Joko Dwiantara</h2>
                <p class="text-gray-500">Organizer Event di Surabaya</p>
                <span class="text-sm font-medium text-green-600 bg-green-100 px-3 py-1 rounded-full mt-2 inline-block">Organizer Terverifikasi</span>
            </div>
            <div class="ml-auto">
                <button class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-150">
                    + Ikuti
                </button>
            </div>
        </div>

        {{-- Public Events/Activity --}}
        <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Event yang Dibuat (5 Event)</h3>
            
            <div class="grid grid-cols-2 gap-4">
                {{-- Event Card 1 (Small) --}}
                <div class="bg-gray-50 p-3 rounded-lg border">PESTIVAL SENI RUPA</div>
                {{-- Event Card 2 (Small) --}}
                <div class="bg-gray-50 p-3 rounded-lg border">Konferensi Teknologi</div>
            </div>
            
            <h3 class="text-xl font-semibold text-gray-800 mt-6 mb-4 border-b pb-2">Rating Publik (Rata-rata: 4.8)</h3>
            <p class="text-gray-600">User ini telah membuat 5 event dengan rating rata-rata yang sangat baik.</p>
        </div>
    </div>
</div>
@endsection