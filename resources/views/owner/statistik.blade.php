@extends('layouts.owner')

@section('content')

<h2 class="mb-4">
    Dashboard Owner
</h2>

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card border-primary">
            <div class="card-body">
                <h5>Total Gedung</h5>
                <h2>{{ $totalGedung }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h5>Total Lantai</h5>
                <h2>{{ $totalLantai }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-warning">
            <div class="card-body">
                <h5>Total Booking</h5>
                <h2>{{ $totalBooking }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card border-info">
            <div class="card-body">
                <h5>Booking Pending</h5>
                <h2>{{ $bookingPending }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <h5>Booking Approved</h5>
                <h2>{{ $bookingApproved }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card border-dark">
            <div class="card-body">
                <h5>Total Pendapatan</h5>

                <h2>
                    Rp {{ number_format($totalPendapatan) }}
                </h2>
            </div>
        </div>
    </div>

</div>

@endsection