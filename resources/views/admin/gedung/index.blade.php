@extends('layouts.admin')

@section('content')

<h2>Data Lantai</h2>

<a href="/admin/lantai/create"
    class="btn btn-primary mb-3">
    Tambah Lantai
</a>

<table class="table table-bordered">

    <tr>
        <th>Nama</th>
        <th>No Lantai</th>
        <th>Harga</th>
        <th>Kapasitas</th>
        <th>Aksi</th>
    </tr>

    @foreach($lantais as $lantai)

    <tr>
        <td>{{ $lantai->nama }}</td>
        <td>{{ $lantai->nomor_lantai }}</td>
        <td>Rp {{ number_format($lantai->harga) }}</td>
        <td>{{ $lantai->kapasitas }}</td>

        <td>
            <a href="/admin/lantai/edit/{{ $lantai->id }}"
                class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="/admin/lantai/delete/{{ $lantai->id }}"
                class="btn btn-danger btn-sm">
                Hapus
            </a>
        </td>
    </tr>

    @endforeach

</table>

@endsection