<div class="flex flex-col w-64 bg-blue-800 text-white shadow-xl">
    <div class="flex items-center justify-center h-20 shadow-md border-b border-blue-700">
        <span class="text-2xl font-extrabold tracking-wider">Tenant<span class="text-yellow-400">Xpo</span></span>
    </div>

    <div class="p-4">
        <input type="text" placeholder="Cari..." class="w-full px-4 py-2 rounded-lg bg-blue-700 placeholder-blue-300 text-white focus:outline-none focus:ring-2 focus:ring-yellow-400 mb-4">
    </div>

    <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
        {{-- Menu Utama --}}
        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 rounded-lg transition duration-200 hover:bg-blue-700 {{ Request::is('dashboard') ? 'bg-blue-700 border-l-4 border-yellow-400' : '' }}">
            {{-- Icon for Menu/Dashboard --}}
            <span class="mr-3">⭐</span> Dashboard
        </a>

        {{-- Event Menu --}}
        <a href="{{ route('events.index') }}" class="flex items-center px-4 py-2 rounded-lg transition duration-200 hover:bg-blue-700 {{ Request::is('events*') ? 'bg-blue-700 border-l-4 border-yellow-400' : '' }}">
            {{-- Icon for Event --}}
            <span class="mr-3">🎟️</span> Event
        </a>
        
        {{-- Tickets Menu --}}
        <a href="{{ route('tickets.index') }}" class="flex items-center px-4 py-2 rounded-lg transition duration-200 hover:bg-blue-700 {{ Request::is('tickets*') ? 'bg-blue-700 border-l-4 border-yellow-400' : '' }}">
            {{-- Icon for Tickets --}}
            <span class="mr-3">🎫</span> Tiket Saya
        </a>

        {{-- History Menu --}}
        <a href="{{ route('history.index') }}" class="flex items-center px-4 py-2 rounded-lg transition duration-200 hover:bg-blue-700 {{ Request::is('history*') ? 'bg-blue-700 border-l-4 border-yellow-400' : '' }}">
            {{-- Icon for History --}}
            <span class="mr-3">🕒</span> Riwayat
        </a>

        {{-- Settings (Pengaturan) --}}
        <div class="pt-4 border-t border-blue-700">
            <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-2 rounded-lg transition duration-200 hover:bg-blue-700 {{ Request::is('settings*') ? 'bg-blue-700 border-l-4 border-yellow-400' : '' }}">
                {{-- Icon for Settings --}}
                <span class="mr-3">⚙️</span> Pengaturan
            </a>
        </div>
    </nav>
</div>