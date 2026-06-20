<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-2xl font-bold mb-3">
                    Selamat Datang {{ auth()->user()->name }}
                </h3>

                <p>
                    Anda berhasil login sebagai pelanggan.
                </p>

                <div class="mt-5">
                    <a href="/my-bookings"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Booking Saya
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>