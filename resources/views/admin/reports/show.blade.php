@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Detail Laporan #R2025001</h2>
    
    <div class="grid grid-cols-3 gap-8">
        
        {{-- Report Details --}}
        <div class="col-span-2 bg-white p-8 rounded-xl shadow-2xl">
            <h3 class="text-xl font-semibold text-red-700 mb-4">Laporan: Konten Tidak Pantas</h3>
            
            <div class="space-y-4 text-gray-700 mb-6">
                <p><strong>Pelapor:</strong> User C (<a href="#" class="text-blue-600 hover:underline">Lihat Detail</a>)</p>
                <p><strong>Target:</strong> Event 'Pesta Joged Malam' (<a href="#" class="text-blue-600 hover:underline">Lihat Event</a>)</p>
                <p><strong>Waktu Laporan:</strong> 2025-10-01 10:30 WIB</p>
                <p><strong>Prioritas:</strong> <span class="text-red-600 font-bold">Tinggi</span></p>
            </div>

            <h4 class="text-lg font-semibold text-gray-800 mb-2 border-t pt-4">Deskripsi Pelapor</h4>
            <p class="italic text-gray-600 bg-gray-50 p-3 rounded-lg">
                "Deskripsi event ini mengandung bahasa yang vulgar dan tidak sesuai dengan standar komunitas. Mohon ditindaklanjuti segera."
            </p>
        </div>

        {{-- Action Panel --}}
        <div class="col-span-1">
            <div class="sticky top-8 bg-red-50 p-6 rounded-lg shadow-md border-t-4 border-red-500">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Tindakan Moderasi</h3>
                
                <textarea placeholder="Catatan Admin tentang tindakan yang diambil..." rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-3"></textarea>
                
                <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition duration-150 ease-in-out mb-2">
                    Tangguhkan Event/User
                </button>
                <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition duration-150 ease-in-out">
                    Tandai Selesai (Tidak Ada Pelanggaran)
                </button>
            </div>
        </div>
    </div>
</div>
@endsection