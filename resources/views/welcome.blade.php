<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. IZ</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-slate-900 shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-white text-2xl font-bold">
                🏢 PT. IZ
            </h1>

            <div class="flex gap-3">
                <a href="/login"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Login
                </a>

                <a href="/register"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Daftar
                </a>
            </div>

        </div>
    </nav>

    <!-- Header -->
    <section class="bg-blue-700 text-white py-12 text-center">
        <h1 class="text-5xl font-bold mb-3">
            Gedung Serba Guna PT. IZ
        </h1>

        <p class="text-xl">
            Tersedia Hingga 8 Lantai Untuk Disewa
        </p>
    </section>

    <!-- Lantai -->
    <section class="container mx-auto px-6 py-10">

        <h2 class="text-4xl font-bold text-center mb-10">
            Daftar Lantai Tersedia
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            @foreach($lantais as $lantai)

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                <img
                    src="{{ asset('lantai/' . $lantai->foto) }}"
                    alt="Foto Lantai"
                    class="w-full h-56 object-cover">
                <div class="p-4">

                    <h3 class="text-2xl font-bold">
                        Lantai {{ $lantai->nomor_lantai }}
                    </h3>

                    <p class="text-gray-600">
                        {{ $lantai->nama }}
                    </p>

                    <p class="mt-2">
                        👥 Kapasitas :
                        <b>{{ $lantai->kapasitas }}</b> orang
                    </p>

                    <p class="mb-4">
                        💰 Harga :
                        <b>Rp {{ number_format($lantai->harga,0,',','.') }}</b>
                    </p>

                    <a href="/booking/{{ $lantai->id }}"
                        class="block text-center bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg">
                        Booking Sekarang
                    </a>

                </div>

            </div>

            @endforeach

        </div>

    </section>

    <footer class="bg-slate-900 text-white text-center py-6">
        © 2026 PT. IZ
    </footer>

</body>

</html>