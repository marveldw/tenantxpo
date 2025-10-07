@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Manajemen Promosi Event</h2>
    
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-600">Kelola dan tingkatkan visibilitas event Anda dengan kampanye promosi.</p>
        <a href="{{ route('promosi.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150">
            + Buat Promosi Baru
        </a>
    </div>

    {{-- Tabs/Filter for Promosi Status --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <a href="#" class="border-b-2 border-indigo-500 text-indigo-600 py-3 font-medium text-sm">Aktif (2)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Pending (1)</a>
            <a href="#" class="border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 py-3 font-medium text-sm">Selesai (5)</a>
        </nav>
    </div>

    {{-- Promotion List --}}
    <div class="space-y-4">
        {{-- Promotion Item 1 (Active) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Banner Homepage (Premium)</h3>
                    <p class="text-sm text-gray-600 mb-2">Untuk Event: **Pameran Karya Seni Urban**</p>
                    <span class="text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">Status: Aktif</span>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-gray-800">Rp 500.000</p>
                    <p class="text-sm text-gray-500">Sisa Hari: 7 Hari</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('promosi.show', 1) }}" class="text-blue-600 hover:underline text-sm">Lihat Detail</a>
                <a href="{{ route('promosi.edit', 1) }}" class="text-indigo-600 hover:underline text-sm">Edit</a>
                <button class="text-red-600 hover:underline text-sm">Hentikan</button>
            </div>
        </div>

        {{-- Promotion Item 2 (Finished) --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-gray-400 opacity-75">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Email Blast Subscribers</h3>
                    <p class="text-sm text-gray-600 mb-2">Untuk Event: **Workshop Fotografi Dasar**</p>
                    <span class="text-xs font-semibold text-gray-700 bg-gray-100 px-3 py-1 rounded-full">Status: Selesai</span>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-gray-800">Rp 250.000</p>
                    <p class="text-sm text-gray-500">Mulai: 1 Okt 2025</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('promosi.show', 2) }}" class="text-blue-600 hover:underline text-sm">Lihat Statistik</a>
                <button class="text-gray-600 hover:underline text-sm">Arsipkan</button>
            </div>
        </div>
    </div>
</div>
@endsection