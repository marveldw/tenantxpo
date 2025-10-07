<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TenantXpo | @yield('title', 'Dashboard')</title>
    {{-- Tailwind CSS CDN for simplicity in this example --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        
        {{-- Sidebar (Menu) --}}
        @include('components.sidebar')

        <div class="flex-1 flex flex-col overflow-hidden">
            
            {{-- Navbar (Header) --}}
            @include('components.navbar')

            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>