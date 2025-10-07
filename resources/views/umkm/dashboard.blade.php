@extends('components.layouts.app')

@section('content')
<x-slot name="header">Dashboard</x-slot>

<div class="space-y-6">
    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Pendaftaran</p>
                    {{-- $totalRegistrations akan datang dari Controller --}}
                    <h3 class="text-3xl font-bold text-gray-800">{{ $totalRegistrations }}</h3>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-7 h-7 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Event Disetujui</p>
                    {{-- $approvedRegistrations akan datang dari Controller --}}
                    <h3 class="text-3xl font-bold text-gray-800">{{ $approvedRegistrations }}</h3>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-7 h-7 text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Event Selesai</p>
                    {{-- $completedEvents akan datang dari Controller --}}
                    <h3 class="text-3xl font-bold text-gray-800">{{ $completedEvents }}</h3>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                    <i data-lucide="flag-triangle-right" class="w-7 h-7 text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Shortcut Links --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('umkm.events.index') }}"
           class="bg-gradient-to-br from-blue-500 to-tenantxpo-cyan text-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-1 group">
            <i data-lucide="search" class="w-10 h-10 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-lg">Temukan Event</h3>
            <p class="text-sm text-blue-100 mt-1">Cari event menarik</p>
        </a>

        <a href="{{ route('umkm.registrations.index') }}"
           class="bg-gradient-to-br from-green-500 to-emerald-500 text-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-1 group">
            <i data-lucide="list-checks" class="w-10 h-10 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-lg">Pendaftaran</h3>
            <p class="text-sm text-green-100 mt-1">Kelola pendaftaran</p>
        </a>

        <a href="{{ route('umkm.history') }}"
           class="bg-gradient-to-br from-purple-500 to-pink-500 text-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-1 group">
            <i data-lucide="history" class="w-10 h-10 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-lg">Riwayat</h3>
            <p class="text-sm text-purple-100 mt-1">Lihat riwayat</p>
        </a>

        <a href="{{ route('umkm.feedback.index') }}"
           class="bg-gradient-to-br from-tenantxpo-yellow to-orange-500 text-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-1 group">
            <i data-lucide="star" class="w-10 h-10 mb-3 group-hover:scale-110 transition-transform"></i>
            <h3 class="font-semibold text-lg">Rating</h3>
            <p class="text-sm text-yellow-100 mt-1">Beri feedback</p>
        </a>
    </div>

    {{-- Event Mendatang --}}
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i data-lucide="calendar-clock" class="w-5 h-5 mr-2 text-tenantxpo-cyan"></i>
            Event Mendatang Saya
        </h3>
        <div class="space-y-4">
            {{-- $upcomingEvents akan datang dari Controller --}}
            @forelse($upcomingEvents as $registration)
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg border border-blue-100 hover:shadow-md transition">
                    <div class="flex items-center space-x-4">
                        @if($registration->event->image)
                            <img src="{{ asset('storage/' . $registration->event->image) }}"
                                 alt="{{ $registration->event->name }}"
                                 class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-blue-200 rounded-lg flex items-center justify-center">
                                <i data-lucide="calendar" class="w-8 h-8 text-blue-600"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $registration->event->name }}</h4>
                            <p class="text-sm text-gray-600">
                                {{ $registration->event->start_date->format('d M Y') }} -
                                {{ $registration->event->end_date->format('d M Y') }}
                            </p>
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-semibold rounded-full
                                {{ $registration->status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('umkm.registrations.show', $registration) }}"
                       class="text-tenantxpo-cyan hover:text-cyan-700">
                        <i data-lucide="arrow-right" class="w-6 h-6"></i>
                    </a>
                </div>
            @empty
                <div class="text-center py-12">
                    <i data-lucide="calendar-x" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                    <p class="text-gray-500 mb-4">Anda belum memiliki event mendatang</p>
                    <a href="{{ route('umkm.events.index') }}"
                       class="inline-flex items-center bg-tenantxpo-cyan hover:bg-cyan-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i data-lucide="search" class="w-5 h-5 mr-2"></i>
                        Temukan Event Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pendaftaran Terbaru --}}
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i data-lucide="clock" class="w-5 h-5 mr-2 text-tenantxpo-cyan"></i>
            Pendaftaran Terbaru
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    {{-- $recentRegistrations akan datang dari Controller --}}
                    @forelse($recentRegistrations as $registration)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">{{ $registration->event->name }}</p>
                                <p class="text-sm text-gray-600">{{ $registration->event->location }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $registration->created_at->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                                    {{ $registration->status === 'approved' ? 'bg-green-100 text-green-700' :
                                       ($registration->status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                                       ($registration->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700')) }}">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('umkm.registrations.show', $registration) }}"
                                   class="text-tenantxpo-cyan hover:text-cyan-700 text-sm font-semibold flex items-center">
                                    Lihat Detail
                                    <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                Belum ada pendaftaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection