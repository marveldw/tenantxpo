@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard [cite: 44]</h2>
    
    {{-- Key Metrics (Rekap Event) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Total Events Attended --}}
        <div class="p-5 rounded-xl shadow-lg" style="background-color: #fce83a;">
            <p class="text-sm font-semibold text-gray-700">Event Diikuti</p>
            <p class="text-4xl font-extrabold text-gray-900 mt-1">12</p>
            <p class="text-sm text-gray-700">Total event yang kamu ikuti</p>
        </div>

        {{-- Total Bookmarks --}}
        <div class="p-5 rounded-xl shadow-lg bg-blue-400">
            <p class="text-sm font-semibold text-white">Event Tersimpan</p>
            <p class="text-4xl font-extrabold text-white mt-1">20 [cite: 49]</p>
            <p class="text-sm text-white">Event yang kamu simpan (bookmark) [cite: 52]</p>
        </div>

        {{-- Completion Rate (Placeholder) --}}
        <div class="p-5 rounded-xl shadow-lg" style="background-color: #ff69b4;">
            <p class="text-sm font-semibold text-white">Tingkat Penyelesaian</p>
            <p class="text-4xl font-extrabold text-white mt-1">85%</p>
            <p class="text-sm text-white">Tiket berhasil di-scan</p>
        </div>
    </div>
    
    {{-- Feedback & Calendar --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Feedback & Rating (Placeholder for cards) --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Feedback & Rating</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-gray-100 rounded-lg">
                    <p class="text-lg font-medium">Beri Rating Event</p>
                    <p class="text-sm text-gray-600">Event yang baru selesai</p>
                </div>
                <div class="p-4 bg-gray-100 rounded-lg">
                    <p class="text-lg font-medium">Lihat Semua Review</p>
                    <p class="text-sm text-gray-600">Review yang kamu berikan</p>
                </div>
            </div>
        </div>
        
        {{-- Calendar (Placeholder) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Kalender Event</h3>
            {{-- Simple calendar representation --}}
            <div class="flex flex-col items-center">
                <p class="text-sm font-medium text-gray-500">Agustus 2025</p>
                {{-- A grid of days can be placed here --}}
            </div>
        </div>
    </div>
    
    {{-- Event Graph (Placeholder for chart) --}}
    <div class="mt-8 bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Statistik Jumlah Event Diikuti</h3>
        {{-- Placeholder for a bar chart  --}}
        <div class="h-48 flex items-end justify-between space-x-2">
            @php $data = [20, 70, 50, 80, 40, 60]; @endphp
            @foreach($data as $value)
                <div class="w-1/6 bg-blue-500 hover:bg-blue-600 rounded transition duration-150" style="height: {{ $value }}%"></div>
            @endforeach
        </div>
    </div>
</div>
@endsection