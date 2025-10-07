@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-800">Kebijakan Privasi TenantXpo</h2>
            <p class="mt-4 text-lg text-gray-600">Terakhir Diperbarui: 1 Oktober 2025</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-2xl prose max-w-none">
            <p>TenantXpo berkomitmen untuk melindungi privasi pengguna kami. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda.</p>
            
            <h3 class="text-xl font-bold text-gray-800 mt-6">1. Informasi yang Kami Kumpulkan</h3>
            <ul>
                <li>**Data Akun:** Nama, alamat email, dan password terenkripsi saat pendaftaran.</li>
                <li>**Data Transaksi:** Informasi pemesanan tiket, riwayat pembayaran, dan metode pembayaran (namun kami tidak menyimpan detail kartu kredit).</li>
            </ul>

            <h3 class="text-xl font-bold text-gray-800 mt-6">2. Penggunaan Informasi</h3>
            <p>Kami menggunakan data yang terkumpul untuk:</p>
            <ul>
                <li>Menyediakan layanan platform event (pemesanan, manajemen tiket).</li>
                <li>Personalisasi pengalaman pengguna (rekomendasi event).</li>
                <li>Melakukan analisis dan peningkatan platform.</li>
            </ul>
            
            <p class="mt-6 text-sm text-gray-500">Untuk informasi lebih lanjut, silakan hubungi tim dukungan kami.</p>
        </div>
    </div>
</div>
@endsection