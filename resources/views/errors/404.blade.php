<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center">
            <div class="mb-8">
                <span class="mdi mdi-file-document-remove text-9xl text-gray-300"></span>
            </div>

            <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>

            <h2 class="text-2xl font-semibold text-gray-700 mb-4">Halaman Tidak Ditemukan</h2>

            <p class="text-gray-500 mb-8 max-w-md mx-auto">
                Maaf, halaman yang Anda cari tidak dapat ditemukan. Halaman mungkin telah dihapus atau URL tidak valid.
            </p>

            <div class="space-x-4">
                <a href="{{ url('/') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <span class="mdi mdi-home mr-2"></span>
                    Kembali ke Beranda
                </a>
                <button onclick="history.back()" class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    <span class="mdi mdi-arrow-left mr-2"></span>
                    Kembali
                </button>
            </div>
        </div>
    </div>
</body>
</html>
