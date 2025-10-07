@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Riwayat Event yang Diikuti</h2>
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        {{-- List of attended events, similar to tickets/index but focused on history/rating --}}
        <div class="space-y-4">
            
            {{-- Attended Event Item 1 (Selesai, Belum di-Rating) --}}
            <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg">
                <div class="flex-grow">
                    <p class="text-lg font-bold text-gray-800">Workshop Fotografi Dasar</p>
                    <p class="text-sm text-gray-500">10 Agustus 2025 | Tiket Terpakai</p>
                </div>
                <a href="{{ route('rating.create', 2) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded-lg transition duration-150">
                    Beri Rating ⭐
                </a>
            </div>

            {{-- Attended Event Item 2 (Selesai, Sudah di-Rating) --}}
            <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg opacity-80">
                <div class="flex-grow">
                    <p class="text-lg font-bold text-gray-800">Konser Malam Penuh Bintang</p>
                    <p class="text-sm text-gray-500">15 Juli 2025 | Sudah di-Rating (5/5)</p>
                </div>
                <a href="{{ route('rating.show', 1) }}" class="bg-blue-100 text-blue-800 font-medium py-2 px-4 rounded-lg transition duration-150">
                    Lihat Review
                </a>
            </div>
        </div>
    </div>
</div>
@endsection