@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Daftar Laporan (Reports)</h2>
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        {{-- Report List --}}
        <div class="space-y-4">
            
            {{-- Report Item 1 (Priority High) --}}
            <div class="p-4 border-l-4 border-red-600 bg-red-50 rounded-lg flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-red-800">Report #R2025001: Konten Tidak Pantas</h3>
                    <p class="text-sm text-gray-600">Target: Event 'Pesta Joged Malam'</p>
                    <p class="text-xs text-gray-500">Diajukan: 2 jam yang lalu</p>
                </div>
                <a href="{{ route('admin.reports.show', 1) }}" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg">
                    Tinjau &rarr;
                </a>
            </div>

            {{-- Report Item 2 (Priority Medium) --}}
            <div class="p-4 border-l-4 border-yellow-600 bg-yellow-50 rounded-lg flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-yellow-800">Report #R2025002: Pelanggaran Harga Tiket</h3>
                    <p class="text-sm text-gray-600">Target: Organizer 'Konser Gila'</p>
                    <p class="text-xs text-gray-500">Diajukan: 1 hari yang lalu</p>
                </div>
                <a href="{{ route('admin.reports.show', 2) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 px-4 rounded-lg">
                    Tinjau &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection