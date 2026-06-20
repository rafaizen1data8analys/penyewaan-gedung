@extends('layouts.owner')

@section('content')

<h4 class="mb-4 fw-bold">
    💰 Laporan Pendapatan
</h4>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <h6>Total Pendapatan</h6>

                <h3>
                    Rp {{ number_format($totalPendapatan,0,',','.') }}
                </h3>

                <small>
                    Dari {{ $totalApproved }} booking disetujui
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <h6>Potensi Pendapatan</h6>

                <h3>
                    Rp {{ number_format($pendapatanPending,0,',','.') }}
                </h3>

                <small>
                    Dari {{ $totalPending }} booking pending
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <h6>Rata-rata per Booking</h6>

                <h3>
                    Rp {{ number_format($rataRata,0,',','.') }}
                </h3>

                <small>
                    Berdasarkan booking approved
                </small>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-header fw-semibold">
        📊 Rincian Pendapatan Per Lantai
    </div>

    <div class="card-body p-0">

        <table class="table table-hover mb-0">

            <thead class="table-light">

                <tr>
                    <th>Nama Lantai</th>
                    <th>No Lantai</th>
                    <th>Total Booking</th>
                    <th class="text-end">Pendapatan</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pendapatanPerLantai as $row)

                <tr>

                    <td>
                        {{ $row['nama'] }}
                    </td>

                    <td>
                        {{ $row['lantai'] }}
                    </td>

                    <td>
                        <span class="badge bg-success">
                            {{ $row['jumlah'] }}
                        </span>
                    </td>

                    <td class="text-end fw-bold text-success">
                        Rp {{ number_format($row['total'],0,',','.') }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center py-4">
                        Belum ada pendapatan
                    </td>
                </tr>

                @endforelse

            </tbody>

            @if(count($pendapatanPerLantai) > 0)

            <tfoot class="table-light">

                <tr>

                    <td colspan="3" class="fw-bold">
                        TOTAL
                    </td>

                    <td class="text-end fw-bold text-success">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </td>

                </tr>

            </tfoot>

            @endif

        </table>

    </div>

</div>

@endsection