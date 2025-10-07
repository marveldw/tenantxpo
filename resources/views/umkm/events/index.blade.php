@extends('components.layouts.app')

@section('content')
<x-slot name="header">Temukan Event</x-slot>

<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6">
        {{-- Form menggunakan GET method untuk filter tanpa Livewire --}}
        <form method="GET" action="{{ route('umkm.events.index') }}">
            <div class="grid md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari event berdasarkan nama atau lokasi..."
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-tenantxpo-cyan focus:border-transparent">
                    </div>
                </div>

                <div>
                    <select name="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-tenantxpo-cyan focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        {{-- $categories akan datang dari Controller --}}
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="text"
                           name="location"
                           value="{{ $location }}"
                           placeholder="Lokasi..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-tenantxpo-cyan focus:border-transparent">
                </div>

                <div class="md:col-span-4 flex justify-end space-x-2">
                    <button type="submit" class="bg-tenantxpo-navy text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-slate-700 transition">
                        Filter
                    </button>
                    @if($search || $category || $location)
                        <a href="{{ route('umkm.events.index') }}"
                           class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-300 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- $events akan datang dari Controller --}}
        @forelse($events as $event)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all transform hover:-translate-y-1 group">
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-tenantxpo-cyan to-blue-500">
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}"
                             alt="{{ $event->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i data-lucide="calendar" class="w-20 h-20 text-white opacity-50"></i>
                        </div>
                    @endif

                    <div class="absolute top-3 right-3">
                        <span class="bg-tenantxpo-yellow text-tenantxpo-navy px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $event->category }}
                        </span>
                    </div>
                </div>

                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ $event->name }}</h3>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i data-lucide="calendar" class="w-4 h-4 mr-2 text-tenantxpo-cyan"></i>
                            {{ $event->start_date->format('d M Y') }} - {{ $event->end_date->format('d M Y') }}
                        </div>

                        <div class="flex items-center text-sm text-gray-600">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-2 text-tenantxpo-cyan"></i>
                            {{ $event->location }}
                        </div>

                        <div class="flex items-center text-sm text-gray-600">
                            <i data-lucide="store" class="w-4 h-4 mr-2 text-tenantxpo-cyan"></i>
                            {{ $event->available_booths }} dari {{ $event->total_booths }} booth tersedia
                        </div>

                        <div class="flex items-center text-sm font-semibold text-tenantxpo-cyan">
                            <i data-lucide="tag" class="w-4 h-4 mr-2"></i>
                            Rp {{ number_format($event->price_per_booth, 0, ',', '.') }} / booth
                        </div>
                    </div>

                    <a href="{{ route('umkm.events.show', $event) }}"
                       class="block w-full bg-gradient-to-r from-tenantxpo-navy to-tenantxpo-cyan text-white text-center py-2.5 rounded-lg font-semibold hover:shadow-lg transition">
                        Lihat Detail
                        <i data-lucide="arrow-right" class="w-4 h-4 inline ml-1"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3">
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i data-lucide="search-x" class="w-20 h-20 mx-auto mb-4 text-gray-300"></i>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak ada event ditemukan</h3>
                    <p class="text-gray-600 mb-6">Coba ubah filter pencarian Anda atau periksa kembali nanti</p>
                    @if($search || $category || $location)
                        <a href="{{ route('umkm.events.index') }}"
                           class="bg-tenantxpo-cyan hover:bg-cyan-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                            Reset Filter
                        </a>
                    @endif
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection