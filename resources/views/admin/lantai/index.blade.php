@extends('layouts.admin')

@section('content')

<h2>Data Gedung</h2>

<a href="/admin/gedung/create"
    class="btn btn-primary mb-3">

    Tambah Gedung

</a>

<table class="table table-bordered">

    <tr>

        <th>Foto</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Kapasitas</th>
        <th>Aksi</th>

    </tr>

    @foreach($lantais as $lantai)
    <tr>

        <td>

            @if($lantai->foto)

            <img src="{{ asset('lantai/'.$lantai->foto) }}"
                width="120">

            @endif

        </td>

        <td>{{ $lantai->nama }}</td>

        <td>Rp {{ number_format($lantai->harga) }}</td>

        <td>{{ $lantai->kapasitas }}</td>

        <td>

            <a href="/admin/lantai/edit/{{ $lantai->id }}"
                class="btn btn-warning">
                Edit
            </a>

            <a href="/admin/lantai/delete/{{ $lantai->id }}"
                class="btn btn-danger"
                onclick="return confirm('Yakin hapus data?')">
                Hapus
            </a>

        </td>

    </tr>

    @endforeach

</table>

@endsection