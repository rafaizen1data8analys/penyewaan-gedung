@extends('layouts.admin')

@section('content')

<h3>Laporan Booking</h3>

<table class="table table-bordered">

    <tr>
        <th>Pelanggan</th>
        <th>Gedung</th>
        <th>Lantai</th>
        <th>Tanggal</th>
        <th>Status</th>
    </tr>

    @foreach($bookings as $b)

    <tr>
        <td>{{ $b->user->name }}</td>
        <td>{{ $b->gedung->nama }}</td>
        <td>{{ $b->lantai->nama ?? '-' }}</td>
        <td>{{ $b->tanggal }}</td>
        <td>{{ $b->status }}</td>
    </tr>

    @endforeach

</table>

@endsection