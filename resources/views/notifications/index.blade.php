@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Notifikasi Saya</h2>
    
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('notifications.unread') }}" class="text-blue-600 hover:underline font-medium">Lihat Notifikasi Belum Dibaca Saja</a>
        <button class="text-sm text-gray-500 hover:text-gray-700">Tandai Semua Sudah Dibaca</button>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-lg space-y-4">
        
        {{-- Notification Item 1 (Belum Dibaca) --}}
        <div class="p-4 rounded-lg bg-blue-50 border border-blue-200 flex items-start space-x-3">
            <span class="w-2 h-2 bg-blue-600 rounded-full flex-shrink-0 mt-2"></span>
            <div>
                <p class="font-bold text-gray-800">Tiket Terkonfirmasi</p>
                <p class="text-sm text-gray-600">Tiket untuk Event PESTIVAL SENI RUPA telah sukses dipesan. <span class="text-xs text-blue-500 ml-2">Baru</span></p>
                <p class="text-xs text-gray-400 mt-1">2 jam yang lalu</p>
            </div>
        </div>

        {{-- Notification Item 2 (Sudah Dibaca) --}}
        <div class="p-4 rounded-lg bg-white border border-gray-200 flex items-start space-x-3 opacity-70">
            <span class="w-2 h-2 bg-transparent rounded-full flex-shrink-0 mt-2"></span>
            <div>
                <p class="font-medium text-gray-800">Event Baru Dekat Anda</p>
                <p class="text-sm text-gray-600">Event 'Konser Akustik Kota' akan segera dibuka. Cek detailnya sekarang!</p>
                <p class="text-xs text-gray-400 mt-1">1 hari yang lalu</p>
            </div>
        </div>
    </div>
</div>
@endsection