@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Pembayaran Pesanan</h2>
    
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-2xl">
        
        {{-- Total Summary --}}
        <div class="mb-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
            <div class="flex justify-between text-xl font-bold text-gray-800">
                <p>Total yang Harus Dibayar:</p>
                <p class="text-red-600">Rp 55.000</p>
            </div>
            <p class="text-sm text-gray-500 mt-1">Pembayaran harus diselesaikan dalam 30 menit.</p>
        </div>

        <form action="{{ route('booking.confirmation') }}" method="POST">
            @csrf
            <h3 class="text-xl font-semibold text-blue-700 mb-4">Pilih Metode Pembayaran</h3>
            
            <div class="space-y-4 mb-6">
                {{-- Payment Option 1: Virtual Account --}}
                <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="radio" name="payment_method" value="va" required class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-4 font-medium text-gray-800">Virtual Account (BCA, Mandiri, dll.)</span>
                </label>

                {{-- Payment Option 2: E-Wallet --}}
                <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="radio" name="payment_method" value="e-wallet" class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-4 font-medium text-gray-800">E-Wallet (Gopay, OVO, Dana)</span>
                </label>

                {{-- Payment Option 3: Credit Card (requires input fields) --}}
                <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="radio" name="payment_method" value="card" class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-4 font-medium text-gray-800">Kartu Kredit/Debit</span>
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150">
                    Bayar Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection