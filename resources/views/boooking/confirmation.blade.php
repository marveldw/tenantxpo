@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="max-w-xl mx-auto text-center bg-white p-10 rounded-xl shadow-2xl">
        
        <div class="text-6xl text-green-500 mb-6">
            ✔
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mb-3">Pesanan Berhasil!</h2>
        <p class="text-lg text-gray-600 mb-6">
            Tiket Anda telah berhasil dipesan dan dikirimkan ke email Anda. Silakan cek detail tiket di halaman **Tiket Saya**.
        </p>

        <div class="bg-blue-50 p-4 rounded-lg text-left mb-8">
            <p class="font-bold text-gray-800">Event:</p>
            <p class="text-blue-600 text-lg">PESTIVAL SENI RUPA SURABAYA 2028</p>
            <p class="text-sm text-gray-600 mt-2">Total Dibayar: **Rp 55.000**</p>
        </div>

        <div class="space-x-4">
            <a href="{{ route('tickets.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150">
                Lihat Tiket Saya
            </a>
            <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium py-3 px-6 rounded-lg border border-blue-600 hover:border-blue-800 transition duration-150">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection