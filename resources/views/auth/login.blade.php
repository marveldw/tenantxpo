@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="flex max-w-4xl w-full bg-white shadow-2xl rounded-xl overflow-hidden">
        {{-- Left Panel (Thematic Background) --}}
        <div class="w-1/2 p-10 flex flex-col justify-center items-center bg-cover bg-center" style="background-color: #0c4a6e;">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-white mb-4">Selamat Datang [cite: 19]</h2>
                <p class="text-gray-200 text-lg">di TenantXpo</p>
            </div>
        </div>

        {{-- Right Panel (Login Form) --}}
        <div class="w-1/2 p-10">
            <h3 class="text-3xl font-bold text-gray-800 mb-8">Masuk</h3>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm text-blue-600 hover:text-blue-800" href="{{ route('password.request') }}">
                            Lupa Password? [cite: 22]
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 ease-in-out">
                    Masuk [cite: 21]
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800">
                    Buat Akun Baru [cite: 24]
                </a>
            </p>
        </div>
    </div>
</div>
@endsection