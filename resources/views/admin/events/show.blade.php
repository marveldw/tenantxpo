@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Tinjau Event: PESTIVAL SENI RUPA</h2>
    
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
        <div class="p-8 grid grid-cols-3 gap-8">
            
            {{-- Event Details --}}
            <div class="col-span-2">
                <h3 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">Informasi Event</h3>
                
                <p class="text-gray-600 mb-4">
                    **Organizer:** Joko Dwiantara (<a href="{{ route('admin.users.show', 1) }}" class="text-blue-600 hover:underline">Lihat Profil</a>)
                </p>
                
                <ul class="space-y-2 text-gray-700 text-sm">
                    <li>**Tanggal:** 20 - 22 Desember 2028</li>
                    <li>**Lokasi:** Balai Pemuda, Surabaya</li>
                    <li>**Kategori:** Seni & Budaya</li>
                    <li>**Status Pengajuan:** <span class="text-yellow-600 font-bold">Menunggu Persetujuan</span></li>
                </ul>
                
                <h3 class="text-xl font-semibold text-gray-800 mt-6 mb-3 border-b pb-2">Deskripsi & Lampiran</h3>
                <p class="text-gray-600">
                    Festival Seni Rupa Surabaya 2028 adalah ajang pameran seni terbesar... (deskripsi lengkap)
                </p>
                <a href="#" class="mt-3 block text-blue-600 hover:underline text-sm">Lihat Dokumen Verifikasi (Izin, dll)</a>
            </div>

            {{-- Moderation Panel --}}
            <div class="col-span-1">
                <div class="sticky top-8 bg-yellow-50 p-6 rounded-lg shadow-md border-t-4 border-yellow-500">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Panel Moderasi</h3>
                    
                    <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition duration-150 ease-in-out mb-3">
                        ✅ Setujui Event (Publish)
                    </button>
                    
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg transition duration-150 ease-in-out mb-3">
                        ❌ Tolak Event
                    </button>
                    
                    <textarea placeholder="Catatan Admin (Opsional)..." rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection