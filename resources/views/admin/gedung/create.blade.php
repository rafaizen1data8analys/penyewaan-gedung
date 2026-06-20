@extends('layouts.admin')

@section('content')

<h2>Tambah Lantai</h2>

<form action="/admin/lantai/store"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Nama Lantai</label>
        <input type="text"
               name="nama"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Nomor Lantai</label>
        <input type="number"
               name="nomor_lantai"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
               name="harga"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Kapasitas</label>
        <input type="number"
               name="kapasitas"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"
                  rows="4"></textarea>
    </div>

    <div class="mb-3">
        <label>Foto Lantai</label>
        <input type="file"
               name="foto"
               class="form-control">
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection