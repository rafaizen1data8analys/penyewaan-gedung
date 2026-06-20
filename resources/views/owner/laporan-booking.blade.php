@extends('layouts.owner')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">📋 Laporan Booking</h4>

    <div class="d-flex gap-2">
        <form method="GET">
            <select name="status"
                class="form-select form-select-sm"
                onchange="this.form.submit()">

                <option value="">Semua Status</option>

                <option value="pending"
                    {{ request('status')=='pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="approved"
                    {{ request('status')=='approved' ? 'selected' : '' }}>
                    Approved
                </option>

                <option value="rejected"
                    {{ request('status')=='rejected' ? 'selected' : '' }}>
                    Rejected
                </option>

            </select>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">

    <div class="card-body p-0">

        <table class="table table-hover mb-0">

            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Tanggal Booking</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($bookings as $i => $b)

                <tr>

                    <td>{{ $i + 1 }}</td>

                    <td>{{ $b->user->name }}</td>

                    <td>{{ $b->gedung->nama }}</td>

                    <td>
                        @if($b->lantai)
                        {{ $b->lantai->nama }}
                        <br>
                        <small class="text-muted">
                            Lantai {{ $b->lantai->nomor_lantai }}
                        </small>
                        @endif
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}
                    </td>

                    <td>
                        @if($b->lantai)
                        Rp {{ number_format($b->lantai->harga,0,',','.') }}
                        @else
                        -
                        @endif
                    </td>

                    <td>

                        <span class="badge
                        @if($b->status=='approved')
                            bg-success
                        @elseif($b->status=='rejected')
                            bg-danger
                        @else
                            bg-warning text-dark
                        @endif">

                            {{ ucfirst($b->status) }}

                        </span>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="text-center text-muted py-4">
                        Belum ada data booking
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="card-footer bg-white text-muted small">
        Total : {{ $bookings->count() }} booking
    </div>

</div>

@endsection