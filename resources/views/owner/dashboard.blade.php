@extends('layouts.owner')

@section('content')

<h4 class="mb-4 fw-bold">📊 Dashboard Owner</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-primary">
            <div class="card-body">
                <h6 class="card-title opacity-75">Total Lantai</h6>
                <h2 class="fw-bold">{{ $totalLantai }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-success">
            <div class="card-body">
                <h6 class="card-title opacity-75">Total Booking</h6>
                <h2 class="fw-bold">{{ $totalBooking }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-info">
            <div class="card-body">
                <h6 class="card-title opacity-75">Disetujui</h6>
                <h2 class="fw-bold">{{ $approved }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-danger">
            <div class="card-body">
                <h6 class="card-title opacity-75">Ditolak</h6>
                <h2 class="fw-bold">{{ $rejected }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">📅 Booking Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pelanggan</th>
                    <th>Gedung</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $b)
                <tr>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->gedung->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</td>
                    <td>
                        <span class="badge
                            @if($b->status=='approved') bg-success
                            @elseif($b->status=='rejected') bg-danger
                            @else bg-warning text-dark @endif">
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada booking</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection