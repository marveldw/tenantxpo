@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Analytics Platform Keseluruhan</h2>
    
    {{-- Key Platform Stats --}}
    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="p-5 rounded-xl shadow-lg bg-blue-100 text-blue-800">
            <p class="text-sm font-semibold">Total Event Dibuat</p>
            <p class="text-4xl font-extrabold mt-1">1,500</p>
        </div>
        <div class="p-5 rounded-xl shadow-lg bg-green-100 text-green-800">
            <p class="text-sm font-semibold">Total Tiket Terjual (Semua Waktu)</p>
            <p class="text-4xl font-extrabold mt-1">50K</p>
        </div>
        <div class="p-5 rounded-xl shadow-lg bg-yellow-100 text-yellow-800">
            <p class="text-sm font-semibold">Tingkat Retensi User</p>
            <p class="text-4xl font-extrabold mt-1">65%</p>
        </div>
    </div>
    
    {{-- User Growth Chart --}}
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Grafik Pertumbuhan Pengguna</h3>
        <div class="h-64 border border-gray-200 flex items-center justify-center text-gray-400">
            Line Chart Placeholder (Registrasi Bulanan)
        </div>
    </div>
</div>
@endsection