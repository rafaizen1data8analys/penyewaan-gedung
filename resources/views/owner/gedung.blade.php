@extends('layouts.owner')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">🏢 Data Lantai</h4>
</div>

<div class="row g-3">

    @forelse($lantais as $lantai)

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">

            @if($lantai->foto)
            <img src="/lantai/{{ $lantai->foto }}"
                class="card-img-top"
                style="height:220px;object-fit:cover;">
            @else
            <div class="d-flex align-items-center justify-content-center bg-light"
                style="height:220px;font-size:4rem;">
                🏢
            </div>
            @endif

            <div class="card-body">

                <h5 class="fw-bold">
                    {{ $lantai->nama }}
                </h5>

                <p class="text-muted">
                    Lantai {{ $lantai->nomor_lantai }}
                </p>

                <p>
                    {{ $lantai->deskripsi }}
                </p>

                <hr>

                <div>
                    👥 Kapasitas :
                    <b>{{ $lantai->kapasitas }}</b> orang
                </div>

                <div>
                    💰 Harga :
                    <b>
                        Rp {{ number_format($lantai->harga,0,',','.') }}
                    </b>
                </div>

            </div>

            <div class="card-footer bg-white">

                <span class="badge bg-success">
                    {{ $lantai->bookings_count ?? 0 }}
                    Booking
                </span>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">
        <div class="alert alert-warning">
            Belum ada data lantai
        </div>
    </div>

    @endforelse

</div>

@endsection