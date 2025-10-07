@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Riwayat Aktivitas Saya</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        {{-- Card: Event yang Diikuti --}}
        <a href="{{ route('history.attended') }}" class="block bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-t-4 border-blue-600">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Event yang Diikuti</h3>
            <p class="text-gray-500">Lihat semua event yang pernah Anda hadiri atau pesan tiketnya.</p>
            <span class="mt-4 inline-block text-blue-600 font-medium">&rarr; Lihat Riwayat (12 Event)</span>
        </a>

        {{-- Card: Event yang Dibuat (Khusus Organizer) --}}
        <a href="{{ route('history.created') }}" class="block bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-t-4 border-yellow-500">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Event yang Saya Buat</h3>
            <p class="text-gray-500">Akses riwayat event yang Anda publikasikan sebagai organizer.</p>
            <span class="mt-4 inline-block text-yellow-600 font-medium">&rarr; Lihat Riwayat (5 Event)</span>
        </a>

        {{-- Card: Event yang Di-bookmark --}}
        <a href="{{ route('history.bookmarked') }}" class="block bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-t-4 border-indigo-600">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Event Tersimpan (Bookmark)</h3>
            <p class="text-gray-500">Daftar event yang Anda simpan untuk dilihat nanti.</p>
            <span class="mt-4 inline-block text-indigo-600 font-medium">&rarr; Lihat Bookmark (20 Event)</span>
        </a>
    </div>

</div>
@endsection