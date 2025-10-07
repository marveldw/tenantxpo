@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-800">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <p class="mt-4 text-lg text-gray-600">Temukan jawaban cepat untuk pertanyaan umum Anda.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-2xl space-y-6">
            {{-- FAQ Item 1 --}}
            <details class="group border-b border-gray-200 pb-4">
                <summary class="flex justify-between items-center cursor-pointer list-none text-xl font-semibold text-gray-800 hover:text-blue-600 transition duration-150">
                    Bagaimana cara saya membuat event baru di TenantXpo?
                    <span class="transition group-open:rotate-180">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                    </span>
                </summary>
                <div class="text-gray-600 mt-3 pl-4">
                    Anda harus mendaftar sebagai **Organizer** terlebih dahulu, kemudian masuk ke **Organizer Dashboard** dan pilih menu **Buat Event Baru**.
                </div>
            </details>

            {{-- FAQ Item 2 --}}
            <details class="group border-b border-gray-200 pb-4">
                <summary class="flex justify-between items-center cursor-pointer list-none text-xl font-semibold text-gray-800 hover:text-blue-600 transition duration-150">
                    Bagaimana cara mendapatkan tiket setelah melakukan pembayaran?
                    <span class="transition group-open:rotate-180">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">...</svg>
                    </span>
                </summary>
                <div class="text-gray-600 mt-3 pl-4">
                    Setelah pembayaran terkonfirmasi, tiket akan langsung dikirimkan ke email Anda dan dapat diakses kapan saja melalui halaman **Tiket Saya** di dashboard.
                </div>
            </details>
            
            {{-- ... More FAQ items ... --}}
        </div>
    </div>
</div>
@endsection