@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    {{-- Ganti Judul Sesuai View --}}
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Event Berdasarkan Kategori: Seni</h2> 
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        {{-- Isi Konten Utama Di Sini --}}
        
        <p class="text-gray-600">Daftar event yang termasuk dalam kategori 'Seni & Budaya' akan ditampilkan di sini.</p>
        {{-- Contoh pemanggilan component Event Card --}}
        {{-- @include('components.event-card', ['event' => $event]) --}}
    </div>
</div>
@endsection