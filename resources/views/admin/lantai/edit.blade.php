@extends('layouts.admin')

@section('content')

<h2>Edit Lantai</h2>

<form action="/admin/lantai/update/{{ $lantai->id }}"
    method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Lantai</label>
        <input type="text"
            name="nama"
            class="form-control"
            value="{{ $lantai->nama }}">
    </div>

    <div class="mb-3">
        <label>Nomor Lantai</label>
        <input type="number"
            name="nomor_lantai"
            class="form-control"
            value="{{ $lantai->nomor_lantai }}">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
            name="harga"
            class="form-control"
            value="{{ $lantai->harga }}">
    </div>

    <div class="mb-3">
        <label>Kapasitas</label>
        <input type="number"
            name="kapasitas"
            class="form-control"
            value="{{ $lantai->kapasitas }}">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
            class="form-control">{{ $lantai->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
        <label>Foto</label>
        <input type="text"
            name="foto"
            class="form-control"
            value="{{ $lantai->foto }}">
    </div>

    <button type="submit"
        class="btn btn-success">
        Update
    </button>

</form>

@endsection