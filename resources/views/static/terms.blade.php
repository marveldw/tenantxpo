@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-800">Ketentuan Layanan (Terms of Service)</h2>
            <p class="mt-4 text-lg text-gray-600">Efektif mulai: 1 Januari 2025</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-2xl prose max-w-none">
            <p>Dengan mengakses atau menggunakan platform TenantXpo, Anda setuju untuk terikat oleh Ketentuan Layanan ini.</p>
            
            <h3 class="text-xl font-bold text-gray-800 mt-6">1. Penggunaan Platform</h3>
            <ul>
                <li>Anda harus berusia minimal 18 tahun untuk menggunakan layanan kami sebagai Organizer.</li>
                <li>Anda bertanggung jawab penuh atas semua aktivitas di bawah akun Anda.</li>
            </ul>

            <h3 class="text-xl font-bold text-gray-800 mt-6">2. Kewajiban Organizer</h3>
            <p>Organizer wajib memastikan bahwa:</p>
            <ul>
                <li>Semua informasi event akurat dan terverifikasi.</li>
                <li>Event yang dipublikasikan tidak melanggar hukum atau hak pihak ketiga mana pun.</li>
                <li>Setiap event yang berbayar harus memiliki perizinan yang sah.</li>
            </ul>
            
            <p class="mt-6 text-sm text-gray-500">Pelanggaran ketentuan dapat menyebabkan penangguhan akun.</p>
        </div>
    </div>
</div>
@endsection