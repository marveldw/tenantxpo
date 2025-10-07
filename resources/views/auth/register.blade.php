@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="flex max-w-4xl w-full bg-white shadow-2xl rounded-xl overflow-hidden">
        {{-- Left Panel (Thematic Background) --}}
        <div class="w-1/2 p-10 flex flex-col justify-center items-center bg-cover bg-center" style="background-color: #0c4a6e;">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-white mb-4">Selamat Datang</h2>
                <p class="text-gray-200 text-lg">Buat akun Anda sekarang di TenantXpo.</p>
            </div>
        </div>

        {{-- Right Panel (Register Form) --}}
        <div class="w-1/2 p-10">
            <h3 class="text-3xl font-bold text-gray-800 mb-8">Daftar Akun Baru</h3>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                {{-- Name --}}
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Confirm Password --}}
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 ease-in-out">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">
                    Masuk
                </a>
            </p>
        </div>
    </div>
</div>
@endsection