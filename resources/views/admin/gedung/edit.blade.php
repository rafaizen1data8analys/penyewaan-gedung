@extends('layouts.admin')

@section('content')

<h2>Edit Gedung</h2>

<form action="/admin/gedung/update/{{ $gedung->id }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Nama Gedung</label>

        <input type="text"
            name="nama"
            class="form-control"
            value="{{ $gedung->nama }}">

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
            name="harga"
            class="form-control"
            value="{{ $gedung->harga }}">

    </div>

    <div class="mb-3">

        <label>Kapasitas</label>

        <input type="number"
            name="kapasitas"
            class="form-control"
            value="{{ $gedung->kapasitas }}">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="deskripsi"
            class="form-control">{{ old('deskripsi', $gedung->deskripsi) }}</textarea>
    </div>

    <div class="mb-3">

        <label>Foto Baru</label>

        <input type="file"
            name="foto"
            class="form-control">

    </div>

    <button class="btn btn-success">

        Update

    </button>

</form>

@endsection