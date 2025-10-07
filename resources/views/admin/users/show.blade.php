@extends('layouts.organizer')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Edit Event: PESTIVAL SENI RUPA SURABAYA</h2>
    
    <form action="{{ route('events.update', $event_id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-xl shadow-2xl">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Event Details --}}
            <div>
                <h3 class="text-xl font-semibold text-blue-700 mb-4">Informasi Dasar</h3>
                
                <div class="mb-5">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Nama Event</label>
                    <input type="text" name="title" id="title" value="PESTIVAL SENI RUPA SURABAYA 2028" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="mb-5">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">Festival Seni Rupa Surabaya 2028 adalah ajang pameran seni terbesar...</textarea>
                </div>
                
                <div class="mb-5">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="1" selected>Seni & Budaya</option>
                        <option value="2">Musik</option>
                    </select>
                </div>
            </div>

            {{-- Schedule and Location --}}
            <div>
                <h3 class="text-xl font-semibold text-blue-700 mb-4">Waktu & Lokasi</h3>

                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="2028-12-20" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" value="2028-12-22" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-5">
                    <label for="location_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                    <input type="text" name="location_name" id="location_name" value="Balai Pemuda" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>
        
        <hr class="my-8 border-gray-200">
        
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150 ease-in-out">
                Simpan Perubahan Event
            </button>
        </div>
    </form>
</div>
@endsection