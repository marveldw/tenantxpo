@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="max-w-md w-full p-8 bg-white shadow-2xl rounded-xl">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Lupa Password?</h2>
            <p class="text-gray-600 mt-2">Masukkan email Anda untuk menerima link reset password.</p>
        </div>
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-150 ease-in-out">
                Kirim Link Reset
            </button>
        </form>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">&larr; Kembali ke Login</a>
        </p>
    </div>
</div>
@endsection