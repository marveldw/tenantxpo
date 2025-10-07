@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Pengaturan Sistem</h2>
    
    <div class="bg-white p-8 rounded-xl shadow-2xl">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            
            <h3 class="text-xl font-semibold text-blue-700 mb-4">Pengaturan Komisi Platform</h3>
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label for="commission_rate" class="block text-sm font-medium text-gray-700 mb-1">Persentase Komisi (%)</label>
                    <input type="number" name="commission_rate" id="commission_rate" value="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label for="payout_fee" class="block text-sm font-medium text-gray-700 mb-1">Biaya Penarikan Dana (Flat)</label>
                    <input type="number" name="payout_fee" id="payout_fee" value="5000" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>

            <h3 class="text-xl font-semibold text-blue-700 mb-4 mt-8">Batas Moderasi</h3>
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label for="max_pending_days" class="block text-sm font-medium text-gray-700 mb-1">Maksimum Hari Menunggu Persetujuan</label>
                    <input type="number" name="max_pending_days" id="max_pending_days" value="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-150">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection