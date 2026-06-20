@extends('layouts.admin')

@section('content')

<h1>Pemesanan Data</h1>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Pengguna</th>
            <th>Gedung</th>
            <th>Lantai</th>
            <th>Harga</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($bookings as $b)

        <tr>

            <td>{{ $b->id }}</td>

            <td>{{ $b->user->name }}</td>

            <td>{{ $b->gedung->nama }}</td>

            <td>
                @if($b->lantai)
                {{ $b->lantai->nama }}
                (Lantai {{ $b->lantai->nomor_lantai }})
                @endif
            </td>

            <td>
                @if($b->lantai)
                Rp {{ number_format($b->lantai->harga) }}
                @endif
            </td>

            <td>{{ $b->tanggal }}</td>

            <td>

                @if($b->status=='pending')
                <span class="badge bg-warning">Pending</span>
                @elseif($b->status=='approved')
                <span class="badge bg-success">Approved</span>
                @else
                <span class="badge bg-danger">Rejected</span>
                @endif

            </td>

            <td>

                @if($b->status == 'pending')

                <a href="/admin/booking/approve/{{ $b->id }}"
                    class="btn btn-success btn-sm">
                    Approve
                </a>

                <a href="/admin/booking/reject/{{ $b->id }}"
                    class="btn btn-danger btn-sm">
                    Reject
                </a>

                @endif

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection