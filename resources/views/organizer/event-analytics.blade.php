@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-2">Analytics Event</h2>
    <h3 class="text-xl text-blue-600 mb-6">PESTIVAL SENI RUPA SURABAYA 2028</h3>
    
    {{-- Key Performance Indicators (KPIs) --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        {{-- Tickets Sold --}}
        <div class="p-5 rounded-xl shadow-lg bg-green-100 text-green-800">
            <p class="text-sm font-semibold">Tiket Terjual</p>
            <p class="text-3xl font-extrabold mt-1">850/1000</p>
        </div>

        {{-- Revenue --}}
        <div class="p-5 rounded-xl shadow-lg bg-yellow-100 text-yellow-800">
            <p class="text-sm font-semibold">Pendapatan Kotor</p>
            <p class="text-3xl font-extrabold mt-1">Rp 45 Juta</p>
        </div>

        {{-- Views --}}
        <div class="p-5 rounded-xl shadow-lg bg-blue-100 text-blue-800">
            <p class="text-sm font-semibold">Halaman Dilihat</p>
            <p class="text-3xl font-extrabold mt-1">12,500</p>
        </div>
        
        {{-- Conversion Rate --}}
        <div class="p-5 rounded-xl shadow-lg bg-indigo-100 text-indigo-800">
            <p class="text-sm font-semibold">Tingkat Konversi</p>
            <p class="text-3xl font-extrabold mt-1">6.8%</p>
        </div>
    </div>
    
    {{-- Sales Over Time Chart --}}
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Penjualan Tiket Harian</h3>
        <div class="h-64 border border-gray-200 flex items-center justify-center text-gray-400">
            Line Chart Placeholder (Data Penjualan Harian)
        </div>
    </div>
    
    {{-- Ticket Type Breakdown --}}
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Rincian Jenis Tiket</h3>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Tiket</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terjual</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">Reguler</td>
                    <td class="px-6 py-4 whitespace-nowrap">500</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp 25.000.000</td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">VIP</td>
                    <td class="px-6 py-4 whitespace-nowrap">350</td>
                    <td class="px-6 py-4 whitespace-nowrap">Rp 20.000.000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection