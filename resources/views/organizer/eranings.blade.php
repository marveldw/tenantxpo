@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Pendapatan Organizer</h2>
    
    {{-- Summary Box --}}
    <div class="bg-blue-800 text-white p-6 rounded-xl shadow-xl flex justify-between items-center mb-8">
        <div>
            <p class="text-sm opacity-80">Saldo Tersedia untuk Ditarik</p>
            <p class="text-4xl font-extrabold mt-1">Rp 15.250.000</p>
        </div>
        <a href="{{ route('organizer.payouts') }}" class="bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold py-2 px-6 rounded-lg transition duration-150">
            Tarik Dana Sekarang
        </a>
    </div>

    {{-- History Table (Simplified) --}}
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Transaksi (6 Bulan Terakhir)</h3>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">Penarikan Dana #1234</td>
                    <td class="px-6 py-4 whitespace-nowrap">01 Okt 2025</td>
                    <td class="px-6 py-4 whitespace-nowrap text-red-600">- Rp 10.000.000</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">Selesai</span></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">Pendapatan Event Seni Rupa</td>
                    <td class="px-6 py-4 whitespace-nowrap">28 Sep 2025</td>
                    <td class="px-6 py-4 whitespace-nowrap text-green-600">+ Rp 7.500.000</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">Selesai</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection