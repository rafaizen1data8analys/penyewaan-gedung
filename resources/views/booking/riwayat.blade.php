@extends('layouts.pelanggan')

@section('content')

<h2 class="text-xl font-bold text-gray-800 mb-5">📋 Riwayat Booking</h2>

@if($bookings->isEmpty())
    <div class="bg-white rounded-xl shadow p-10 text-center text-gray-400">
        <p class="text-4xl mb-3">📭</p>
        <p>Belum ada riwayat booking.</p>
    </div>
@else
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Gedung</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Harga</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($bookings as $i => $b)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $b->gedung->nama }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-600">Rp {{ number_format($b->gedung->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($b->status == 'approved') bg-green-100 text-green-700
                            @elseif($b->status == 'rejected') bg-red-100 text-red-700
                            @else bg-yellow-100 text-yellow-700 @endif">
                            @if($b->status == 'approved') ✅ Disetujui
                            @elseif($b->status == 'rejected') ❌ Ditolak
                            @else ⏳ Menunggu @endif
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
