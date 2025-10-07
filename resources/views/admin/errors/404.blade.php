<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found | TenantXpo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center p-8 bg-white rounded-xl shadow-2xl">
        <h1 class="text-9xl font-extrabold text-blue-600">404</h1>
        <h2 class="text-3xl font-semibold text-gray-800 mt-4 mb-4">Halaman Tidak Ditemukan</h2>
        <p class="text-gray-600 mb-8">
            Maaf, halaman yang Anda cari mungkin telah dipindahkan atau tidak ada.
        </p>
        <a href="{{ url('/') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>