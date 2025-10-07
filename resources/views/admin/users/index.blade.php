@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Kelola Pengguna Platform</h2>
    
    <div class="bg-white p-6 rounded-xl shadow-lg">
        {{-- Search and Filter --}}
        <div class="mb-4 flex justify-between items-center">
            <input type="text" placeholder="Cari berdasarkan nama atau email..." class="px-4 py-2 border border-gray-300 rounded-lg w-1/3">
            <select class="px-4 py-2 border border-gray-300 rounded-lg">
                <option>Semua Peran</option>
                <option>Organizer</option>
                <option>User Biasa</option>
                <option>Admin</option>
            </select>
        </div>

        {{-- Users Table --}}
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">Joko Dwiantara</td>
                    <td class="px-6 py-4 whitespace-nowrap">joko@txpo.com</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-indigo-600">Organizer</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">Aktif</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.users.show', 1) }}" class="text-blue-600 hover:text-blue-900 text-sm">Detail</a>
                    </td>
                </tr>
                {{-- More users... --}}
            </tbody>
        </table>
    </div>
</div>
@endsection