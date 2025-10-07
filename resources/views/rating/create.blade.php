@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Beri Rating & Review</h2>
    
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-2xl">
        <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-blue-700">Workshop Fotografi Dasar</h3>
            <p class="text-sm text-gray-500">10 Agustus 2025</p>
        </div>

        <form action="{{ route('rating.store') }}" method="POST">
            @csrf
            
            <div class="mb-6 text-center">
                <label class="block text-lg font-medium text-gray-700 mb-3">Rating Anda</label>
                {{-- Simple Star Rating Component (Placeholder) --}}
                <div class="text-4xl space-x-2 text-yellow-400">
                    <span class="cursor-pointer hover:text-yellow-500">★</span>
                    <span class="cursor-pointer hover:text-yellow-500">★</span>
                    <span class="cursor-pointer hover:text-yellow-500">★</span>
                    <span class="cursor-pointer text-gray-300 hover:text-yellow-500">★</span>
                    <span class="cursor-pointer text-gray-300 hover:text-yellow-500">★</span>
                </div>
                <input type="hidden" name="rating_value" value="3" id="rating-input">
            </div>

            <div class="mb-6">
                <label for="review" class="block text-sm font-medium text-gray-700 mb-1">Tulis Review Anda (Opsional)</label>
                <textarea name="review" id="review" rows="4" placeholder="Bagaimana pengalaman Anda di event ini?" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150">
                    Kirim Review
                </button>
            </div>
        </form>
    </div>
</div>
@endsection