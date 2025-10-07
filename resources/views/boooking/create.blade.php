@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Pesan Tiket Event</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Event Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-lg sticky top-8">
                <h3 class="text-xl font-bold text-gray-800 mb-2">PESTIVAL SENI RUPA SURABAYA 2028</h3>
                <p class="text-sm text-gray-500 mb-4">20 - 22 Desember 2028 | Balai Pemuda</p>
                
                <hr class="my-4">
                
                <h4 class="text-lg font-semibold text-gray-700 mb-3">Rincian Pesanan</h4>
                {{-- Ticket items list --}}
                <div class="flex justify-between text-sm text-gray-600">
                    <p>Tiket Reguler (x1)</p>
                    <p>Rp 50.000</p>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <p>Biaya Layanan</p>
                    <p>Rp 5.000</p>
                </div>
                <hr class="my-3">
                <div class="flex justify-between text-base font-bold text-gray-800">
                    <p>Total Pembayaran</p>
                    <p>Rp 55.000</p>
                </div>
            </div>
        </div>

        {{-- Booking Form --}}
        <div class="lg:col-span-2">
            <form action="{{ route('booking.payment') }}" method="POST" class="bg-white p-8 rounded-xl shadow-2xl">
                @csrf
                
                <h3 class="text-xl font-semibold text-blue-700 mb-4">1. Pilih Tiket</h3>
                <div class="mb-6 p-4 border border-gray-200 rounded-lg space-y-4">
                    {{-- Ticket Type Selection 1 --}}
                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                        <div>
                            <p class="font-bold text-gray-800">Tiket Reguler</p>
                            <p class="text-sm text-green-600 font-semibold">Rp 50.000</p>
                        </div>
                        <input type="number" min="0" value="1" class="w-16 text-center border border-gray-300 rounded-lg py-1">
                    </div>
                    
                    {{-- Ticket Type Selection 2 --}}
                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                        <div>
                            <p class="font-bold text-gray-800">Tiket VIP</p>
                            <p class="text-sm text-red-600 font-semibold">Rp 150.000</p>
                        </div>
                        <input type="number" min="0" value="0" class="w-16 text-center border border-gray-300 rounded-lg py-1">
                    </div>
                </div>

                <h3 class="text-xl font-semibold text-blue-700 mb-4">2. Data Pemesan</h3>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <input type="text" placeholder="Nama Lengkap" required class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg">
                    <input type="email" placeholder="Email" required class="px-4 py-2 border border-gray-300 rounded-lg">
                    <input type="tel" placeholder="Nomor Telepon" required class="px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150">
                        Lanjut ke Pembayaran &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection