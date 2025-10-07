@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Semua Review & Rating Saya</h2>
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="mb-4 flex items-center space-x-4">
            <span class="text-2xl font-bold text-blue-600">4.5/5.0</span>
            <p class="text-gray-600">(Total 10 Review)</p>
        </div>

        <div class="space-y-6">
            {{-- Review Item 1 --}}
            <div class="pb-4 border-b border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-bold text-lg text-gray-800">Konser Malam Penuh Bintang</h4>
                    <span class="text-yellow-500 font-bold">★★★★★</span>
                </div>
                <p class="text-sm text-gray-700 italic mb-2">"Organisasi sangat rapi dan artisnya memukau! Pengalaman yang tak terlupakan."</p>
                <p class="text-xs text-gray-400">Diberi pada 16 Juli 2025</p>
                <a href="{{ route('rating.show', 1) }}" class="text-blue-600 text-sm hover:underline mt-2 inline-block">Lihat Detail &rarr;</a>
            </div>

            {{-- Review Item 2 --}}
            <div class="pb-4 border-b border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-bold text-lg text-gray-800">Lomba Lari Marathon Kota</h4>
                    <span class="text-yellow-500 font-bold">★★★★☆</span>
                </div>
                <p class="text-sm text-gray-700 italic mb-2">"Event lari yang bagus, namun registrasi ulang sedikit lambat."</p>
                <p class="text-xs text-gray-400 mt-1">Diberi pada 5 April 2025</p>
            </div>
        </div>
    </div>
</div>
@endsection