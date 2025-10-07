@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Buat Event Baru </h2>
    
    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow-2xl">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Event Details --}}
            <div>
                <h3 class="text-xl font-semibold text-blue-700 mb-4">Informasi Dasar</h3>
                
                <div class="mb-5">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Nama Event</label>
                    <input type="text" name="title" id="title" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="mb-5">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                
                <div class="mb-5">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Kategori</option>
                        {{-- Options would be dynamically loaded --}}
                    </select>
                </div>
            </div>

            {{-- Schedule and Location --}}
            <div>
                <h3 class="text-xl font-semibold text-blue-700 mb-4">Waktu & Lokasi</h3>

                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-5">
                    <label for="location_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                    <input type="text" name="location_name" id="location_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="mb-5">
                    <label for="banner_image" class="block text-sm font-medium text-gray-700 mb-1">Banner Event</label>
                    <input type="file" name="banner_image" id="banner_image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>
        
        <hr class="my-8 border-gray-200">
        
        {{-- Ticketing Section (Simplified) --}}
        <div class="mb-8">
            <h3 class="text-xl font-semibold text-blue-700 mb-4">Informasi Tiket</h3>
            <div class="mb-5 p-4 border border-dashed border-gray-300 rounded-lg">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tambahkan Jenis Tiket (Contoh)</label>
                {{-- A component for ticket creation would go here, e.g., for 'Free' and 'Paid' tiers --}}
                <div class="bg-white p-3 rounded-lg flex justify-between items-center shadow-sm">
                    <span>Tiket Reguler</span>
                    <span class="font-bold">Rp 50.000</span>
                    <button type="button" class="text-blue-600 text-sm hover:text-blue-800">Edit</button>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150 ease-in-out">
                Publish Event
            </button>
        </div>
    </form>
</div>
@endsection