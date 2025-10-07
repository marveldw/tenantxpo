@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-800">Tentang TenantXpo</h2>
            <p class="mt-4 text-lg text-gray-600">Misi kami adalah menghubungkan komunitas dan memajukan event lokal.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-2xl space-y-8">
            <div class="border-b pb-4">
                <h3 class="text-2xl font-semibold text-gray-800 mb-3">Visi Kami</h3>
                <p class="text-gray-600">Menjadi platform event terdepan di Indonesia, dikenal karena inovasi, keandalan, dan dukungan kuat terhadap penyelenggara event lokal.</p>
            </div>
            
            <div class="border-b pb-4">
                <h3 class="text-2xl font-semibold text-gray-800 mb-3">Bisnis Proses Kami</h3>
                <ol class="list-decimal list-inside text-gray-600 space-y-2">
                    <li>**Buat & Moderasi:** Organizer mengajukan event, yang kemudian dimoderasi oleh tim TenantXpo.</li>
                    <li>**Promosi & Penjualan:** Event dipromosikan melalui fitur Promosi dan tiket dijual melalui sistem booking terintegrasi.</li>
                    <li>**Hadiri & Review:** Peserta menghadiri event menggunakan tiket digital, kemudian memberikan rating dan review.</li>
                </ol>
            </div>

            <div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-3">Bergabung dengan Kami</h3>
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection