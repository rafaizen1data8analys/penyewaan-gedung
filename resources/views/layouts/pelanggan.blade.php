<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penyewaan Gedung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-700 text-white px-6 py-4 shadow">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold">🏛️ Penyewaan Gedung</a>
            <div class="flex gap-1">
                <a href="/" class="px-3 py-2 rounded text-sm hover:bg-blue-600 {{ request()->is('/') ? 'bg-blue-800' : '' }}">🏠 Home</a>
                <a href="/" class="px-3 py-2 rounded text-sm hover:bg-blue-600">🏢 Daftar Gedung</a>
                <a href="/my-bookings" class="px-3 py-2 rounded text-sm hover:bg-blue-600 {{ request()->is('my-bookings') ? 'bg-blue-800' : '' }}">📅 Booking Saya</a>
                <a href="/riwayat" class="px-3 py-2 rounded text-sm hover:bg-blue-600 {{ request()->is('riwayat') ? 'bg-blue-800' : '' }}">📋 Riwayat</a>
                <a href="/profil" class="px-3 py-2 rounded text-sm hover:bg-blue-600 {{ request()->is('profil') ? 'bg-blue-800' : '' }}">👤 Profil</a>
                <form method="POST" action="/logout" class="ml-2">
                    @csrf
                    <button class="px-3 py-2 rounded text-sm border border-white hover:bg-blue-600">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-6 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </div>

</body>
</html>
