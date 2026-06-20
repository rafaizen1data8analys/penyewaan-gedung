@extends('layouts.admin')

@section('content')

<h4 class="mb-4 fw-bold">👥 Data Pelanggan</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Total Booking</th>
                    <th>Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->email }}</td>
                    <td><span class="badge bg-primary">{{ $p->bookings_count }}</span></td>
                    <td>{{ $p->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pelanggan terdaftar</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white text-muted small">Total: {{ $pelanggans->count() }} pelanggan</div>
</div>

@endsection
