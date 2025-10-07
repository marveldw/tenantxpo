@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Organizer Dashboard 👋</h2>
    
    {{-- Key Metrics (Penjualan dan Event) --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        {{-- Total Event --}}
        <div class="p-5 rounded-xl shadow-lg bg-indigo-500 text-white">
            <p class="text-sm font-semibold opacity-80">Event Aktif</p>
            <p class="text-4xl font-extrabold mt-1">5</p>
        </div>

        {{-- Total Tiket Terjual --}}
        <div class="p-5 rounded-xl shadow-lg bg-green-500 text-white">
            <p class="text-sm font-semibold opacity-80">Tiket Terjual (Bulan Ini)</p>
            <p class="text-4xl font-extrabold mt-1">1,250</p>
        </div>

        {{-- Total Pendapatan --}}
        <div class="p-5 rounded-xl shadow-lg bg-yellow-500 text-gray-900">
            <p class="text-sm font-semibold">Pendapatan Bersih (Bulan Ini)</p>
            <p class="text-3xl font-extrabold mt-1">Rp 55 Juta</p>
        </div>
        
        {{-- Review Rating --}}
        <div class="p-5 rounded-xl shadow-lg bg-white border border-gray-200">
            <p class="text-sm font-semibold text-gray-700">Rata-rata Rating Event</p>
            <p class="text-4xl font-extrabold text-blue-600 mt-1">4.8/5.0</p>
        </div>
    </div>
    
    {{-- Sales Chart --}}
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Grafik Penjualan Tiket (6 Bulan Terakhir)</h3>
        {{-- Placeholder for a chart library (e.g., Chart.js) --}}
        <div class="h-64 border border-gray-200 flex items-center justify-center text-gray-400">
            Area Chart Placeholder
        </div>
    </div>
    
    {{-- Quick Actions --}}
    <h3 class="text-xl font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('events.create') }}" class="p-4 text-center bg-blue-100 text-blue-800 rounded-lg hover:bg-blue-200 transition duration-150">
            <p class="font-bold">Buat Event Baru</p>
        </a>
        <a href="{{ route('organizer.events') }}" class="p-4 text-center bg-indigo-100 text-indigo-800 rounded-lg hover:bg-indigo-200 transition duration-150">
            <p class="font-bold">Kelola Event (5)</p>
        </a>
        <a href="{{ route('organizer.earnings') }}" class="p-4 text-center bg-green-100 text-green-800 rounded-lg hover:bg-green-200 transition duration-150">
            <p class="font-bold">Lihat Pendapatan</p>
        </a>
        <a href="{{ route('promosi.create') }}" class="p-4 text-center bg-yellow-100 text-yellow-800 rounded-lg hover:bg-yellow-200 transition duration-150">
            <p class="font-bold">Buat Promosi Baru</p>
        </a>
    </div>
</div>
@endsection