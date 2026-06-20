@extends('layouts.pelanggan')

@section('content')

<h2 class="text-xl font-bold text-gray-800 mb-5">
    📅 Booking Saya (Aktif)
</h2>

@if($bookings->isEmpty())

<div class="bg-white rounded-xl shadow p-10 text-center text-gray-400">
    <p class="text-4xl mb-3">📭</p>

    <p>
        Belum ada booking aktif.
        <a href="/" class="text-blue-600 hover:underline">
            Cari gedung sekarang
        </a>
    </p>
</div>

@else

<div class="space-y-4">

    @foreach($bookings as $b)

    <div class="card mb-3 shadow-sm">
        <div class="card-body">

            <h4>{{ $b->gedung->nama }}</h4>

            <hr>

            <p>
                <strong>Lantai :</strong>
                {{ $b->lantai->nomor_lantai }}
            </p>

            <p>
                <strong>Ruangan :</strong>
                {{ $b->lantai->nama }}
            </p>

            <p>
                <strong>Kapasitas :</strong>
                {{ $b->lantai->kapasitas }} Orang
            </p>

            <p>
                <strong>Harga :</strong>
                Rp {{ number_format($b->lantai->harga) }}
            </p>

            <p>
                <strong>Tanggal :</strong>
                {{ date('d M Y', strtotime($b->tanggal)) }}
            </p>

            <p>
                <strong>Status :</strong>

                @if($b->status=='pending')
                <span class="badge bg-warning">
                    Menunggu Approval
                </span>
                @elseif($b->status=='approved')
                <span class="badge bg-success">
                    Disetujui
                </span>
                @else
                <span class="badge bg-danger">
                    Ditolak
                </span>
                @endif

            </p>

        </div>
    </div>

    @endforeach

</div>

@endif

@endsection