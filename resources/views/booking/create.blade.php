@extends('layouts.pelanggan')

@section('content')

<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold text-gray-800 mb-1">
            Form Booking Lantai
        </h2>

        <p class="text-sm text-gray-500 mb-5">
            Isi tanggal booking yang diinginkan
        </p>

        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-5">

            <h3 class="font-semibold text-blue-800 text-lg">
                {{ $lantai->gedung->nama }}
            </h3>

            <p class="text-sm text-gray-600 mb-2">
                {{ $lantai->nama }}
            </p>

            <div class="flex gap-6 mt-2 text-sm text-blue-700">

                <span>
                    🏢 Lantai {{ $lantai->nomor_lantai }}
                </span>

                <span>
                    👥 {{ $lantai->kapasitas }} orang
                </span>

                <span>
                    💰 Rp {{ number_format($lantai->harga,0,',','.') }}
                </span>

            </div>

            @if($lantai->deskripsi)

            <p class="text-sm text-blue-600 mt-3">
                {{ $lantai->deskripsi }}
            </p>

            @endif

        </div>

        @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <form action="/booking/store" method="POST">

            @csrf

            <input type="hidden"
                name="gedung_id"
                value="{{ $lantai->gedung_id }}">

            <input type="hidden"
                name="lantai_id"
                value="{{ $lantai->id }}">

            <label class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal Booking
            </label>

            <input
                type="date"
                name="tanggal"
                required
                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm mb-5">

            <button
                type="submit"
                class="w-full bg-blue-700 text-white py-2.5 rounded-lg hover:bg-blue-800">
                Booking Sekarang
            </button>

        </form>

        <a href="/"
            class="block text-center text-sm text-gray-400 mt-3">
            ← Kembali
        </a>

    </div>
</div>

@endsection