@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-2xl p-8">
        <div class="flex items-center space-x-6 border-b pb-6 mb-6">
            {{-- User Avatar --}}
            <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-4xl text-gray-600">
                {{-- Placeholder for initials or image  --}}
                JD
            </div>
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Joko Dwiantara</h2>
                <p class="text-gray-500">joko.dwiantara@tenantxpo.com</p>
                <span class="text-sm font-medium text-green-600 bg-green-100 px-3 py-1 rounded-full mt-2 inline-block">Organizer Terverifikasi</span>
            </div>
            <div class="ml-auto">
                <a href="{{ route('profile.edit') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-150">
                    Edit Profil
                </a>
            </div>
        </div>

        {{-- Profile Information Tabs/Sections --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Akun</h3>
                
                <div class="space-y-3 text-gray-700">
                    <p><strong>Username:</strong> @jokodwi</p>
                    <p><strong>Nomor Telepon:</strong> +62 812-XXXX-XXXX</p>
                    <p><strong>Tanggal Bergabung:</strong> 15 Januari 2024</p>
                </div>

                <h3 class="text-xl font-semibold text-gray-800 mt-6 mb-4 border-b pb-2">Aktivitas Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('history.attended') }}" class="block text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-lg transition duration-150">
                        Riwayat Event yang Diikuti &rarr;
                    </a>
                    <a href="{{ route('tickets.index') }}" class="block text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-lg transition duration-150">
                        Tiket Saya &rarr;
                    </a>
                    <a href="{{ route('rating.index') }}" class="block text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-lg transition duration-150">
                        Rating & Review Saya &rarr;
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Pengaturan Lainnya</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('settings.account') }}" class="block text-gray-700 hover:text-blue-600 p-2 rounded-lg transition duration-150 bg-gray-50">
                        Pengaturan Akun & Keamanan
                    </a>
                    <a href="{{ route('settings.notifications') }}" class="block text-gray-700 hover:text-blue-600 p-2 rounded-lg transition duration-150 bg-gray-50">
                        Pengaturan Notifikasi
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full text-left text-red-600 hover:text-white hover:bg-red-500 p-2 rounded-lg transition duration-150 font-medium">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection