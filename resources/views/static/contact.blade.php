@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-800">Hubungi Kami</h2>
            <p class="mt-4 text-lg text-gray-600">Kami siap membantu Anda terkait event, kemitraan, atau dukungan.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-2xl grid grid-cols-1 md:grid-cols-2 gap-8">
            
            {{-- Contact Form --}}
            <div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Kirim Pesan Langsung</h3>
                <form action="#" method="POST" class="space-y-4">
                    <input type="text" placeholder="Nama Lengkap" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <input type="email" placeholder="Email Anda" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option>Pilih Topik Bantuan</option>
                        <option>Dukungan Event</option>
                        <option>Kemitraan/Promosi</option>
                        <option>Masalah Akun</option>
                    </select>
                    <textarea rows="4" placeholder="Pesan Anda" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-150">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="bg-blue-50 p-6 rounded-lg">
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Informasi Kontak Kami</h3>
                <div class="space-y-4">
                    <p><strong>Email Dukungan:</strong> support@tenantxpo.com</p>
                    <p><strong>Telepon:</strong> +62 21 876 5432</p>
                    <p><strong>Alamat Kantor:</strong> Gedung Kreatif Lantai 5, Kota Surabaya, Indonesia</p>
                    
                    <a href="{{ route('static.help') }}" class="block text-blue-600 hover:underline pt-4 border-t border-blue-200">
                        Kunjungi Pusat Bantuan (FAQ) &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection