@extends('layouts.owner')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        🏢 Data Lantai Gedung
    </h4>
</div>

<div class="row g-3">

    @forelse($lantais as $lantai)

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <h5 class="fw-bold">
                    {{ $lantai->nama }}
                </h5>

                <p class="text-muted mb-2">
                    Lantai {{ $lantai->nomor_lantai }}
                </p>

                <p>
                    {{ $lantai->deskripsi }}
                </p>

                <hr>

                <div class="mb-2">
                    👥 Kapasitas :
                    <strong>
                        {{ $lantai->kapasitas }}
                    </strong>
                </div>

                <div class="mb-2">
                    💰 Harga :
                    <strong>
                        Rp {{ number_format($lantai->harga,0,',','.') }}
                    </strong>
                </div>

                <div>
                    🏢 Gedung :
                    <strong>
                        {{ $lantai->gedung->nama }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-warning">
            Belum ada data lantai.
        </div>

    </div>

    @endforelse

</div>

@endsection