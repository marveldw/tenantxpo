@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Detail Tiket Anda</h2>
    
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-2xl border-t-8 border-blue-600">
        
        <div class="text-center mb-6">
            <p class="text-sm font-medium text-blue-600">Tiket Reguler | Kode: TXPO-1234567</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-1">PESTIVAL SENI RUPA SURABAYA 2028</h3>
        </div>

        {{-- QR Code Area (The most important part of the ticket) --}}
        <div class="flex justify-center mb-8">
            <div class="p-4 border-8 border-gray-200 rounded-lg">
                {{-- Placeholder for QR Code 

[Image of a QR Code]
 --}}
                <div class="w-40 h-40 bg-black flex items-center justify-center text-white text-sm">
                    [QR CODE HERE]
                </div>
            </div>
        </div>

        {{-- Ticket Details --}}
        <div class="space-y-3 border-t pt-4">
            <div class="flex justify-between">
                <span class="font-semibold text-gray-700">Tanggal Event:</span>
                <span class="text-gray-600">20 Desember 2028</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold text-gray-700">Lokasi:</span>
                <span class="text-gray-600">Balai Pemuda, Surabaya</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold text-gray-700">Nama Pemegang:</span>
                <span class="text-gray-600">Joko Dwiantara</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold text-gray-700">Status:</span>
                <span class="text-green-600 font-bold">AKTIF</span>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <button onclick="window.print()" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Unduh / Cetak Tiket</button>
        </div>
    </div>
</div>
@endsection