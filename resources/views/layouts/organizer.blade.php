<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer | TenantXpo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        
        {{-- Sidebar Organizer --}}
        @include('components.sidebar', ['role' => 'organizer'])

        <div class="flex-1 flex flex-col overflow-hidden">
            @include('components.navbar') {{-- Navbar tetap sama --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>