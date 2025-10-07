@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Pengaturan Akun</h2>
    
    <div class="max-w-4xl bg-white p-8 rounded-xl shadow-2xl">
        <form method="POST" action="{{ route('settings.update-account') }}">
            @csrf
            @method('PUT') {{-- Assuming PUT method for update --}}
            
            <h3 class="text-xl font-semibold text-blue-700 mb-4">Informasi Dasar</h3>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="Joko Dwiantara" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="joko.dwiantara@example.com" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <hr class="my-6">
            
            <h3 class="text-xl font-semibold text-blue-700 mb-4">Ubah Password</h3>
            <p class="text-sm text-gray-500 mb-4">Kosongkan kolom di bawah jika Anda tidak ingin mengubah password.</p>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                    <input type="password" name="new_password" id="new_password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection