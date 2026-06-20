@extends('layouts.pelanggan')

@section('content')

<h2 class="text-xl font-bold text-gray-800 mb-5">👤 Profil Saya</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Informasi Akun</h3>
        <form method="POST" action="/profil">
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <div class="bg-red-50 text-red-600 text-sm p-3 rounded-lg mb-4">
                    @foreach($errors->all() as $error) <p>• {{ $error }}</p> @endforeach
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>
            <button type="submit" class="w-full bg-blue-700 text-white py-2 rounded-lg text-sm hover:bg-blue-800">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Statistik Booking</h3>
        @php
            $myBookings = auth()->user()->bookings()->with('gedung')->get();
        @endphp
        <div class="space-y-3">
            <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                <span class="text-sm text-gray-600">Total Booking</span>
                <span class="font-bold text-blue-700">{{ $myBookings->count() }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                <span class="text-sm text-gray-600">Disetujui</span>
                <span class="font-bold text-green-700">{{ $myBookings->where('status','approved')->count() }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                <span class="text-sm text-gray-600">Menunggu</span>
                <span class="font-bold text-yellow-700">{{ $myBookings->where('status','pending')->count() }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                <span class="text-sm text-gray-600">Ditolak</span>
                <span class="font-bold text-red-700">{{ $myBookings->where('status','rejected')->count() }}</span>
            </div>
        </div>
    </div>
</div>

@endsection
