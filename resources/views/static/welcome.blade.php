@extends('layouts.guest')

@section('content')
<header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-blue-800">TenantXpo</h1>
        <div>
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium mr-4">Login</a>
            <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out">Register</a>
        </div>
    </div>
</header>

{{-- Welcome Section --}}
<section class="bg-blue-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <h2 class="text-5xl font-extrabold text-blue-900 mb-4">Welcome to <span class="text-indigo-600">TenantXpo</span>!</h2>
            <p class="text-xl text-gray-700 mb-6">Your ultimate platform for discovering, creating, and promoting the best local events.</p>
            <a href="#features" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-8 rounded-full shadow-lg transition duration-300 ease-in-out transform hover:scale-105">Jelajahi Event Sekarang</a>
        </div>
        <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center">
            {{-- Placeholder for the welcome illustration  --}}
        </div>
    </div>
</section>

{{-- About Us (Tentang Kami) Section --}}
<section id="about" class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-3xl font-bold text-gray-900 text-center mb-10">Tentang Kami</h3>
        <div class="flex flex-wrap justify-center items-center">
            {{-- Placeholder for business process info/illustration --}}
            <p class="text-lg text-gray-600 max-w-3xl text-center">TenantXpo connects event organizers with a wider audience, streamlining the process of event creation, promotion, and attendance. Our goal is to make local events thrive.</p>
        </div>
    </div>
</section>

{{-- Features Section (Fitur TenantXpo) --}}
<section id="features" class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-3xl font-bold text-gray-900 text-center mb-12">Fitur TenantXpo</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- Feature 1: Temukan Event --}}
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl font-extrabold text-blue-600 mb-3">1</div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Temukan Event</h4>
                <p class="text-gray-600">Easily find events based on category, location, or date with our powerful search.</p>
            </div>
            {{-- Feature 2: Buat Event --}}
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl font-extrabold text-blue-600 mb-3">2</div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Buat Event</h4>
                <p class="text-gray-600">Simple and intuitive tools for organizers to create and manage their events.</p>
            </div>
            {{-- Feature 3: Promosi Event --}}
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl font-extrabold text-blue-600 mb-3">3</div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Promosi Event</h4>
                <p class="text-gray-600">Access our integrated promotion tools to maximize your event's reach.</p>
            </div>
            {{-- Feature 4: Rating --}}
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                <div class="text-4xl font-extrabold text-blue-600 mb-3">4</div>
                <h4 class="text-xl font-semibold text-gray-900 mb-2">Rating</h4>
                <p class="text-gray-600">See and provide authentic ratings and reviews for events you've attended.</p>
            </div>
        </div>
    </div>
</section>

@endsection