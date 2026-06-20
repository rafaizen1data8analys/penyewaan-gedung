@extends('layouts.admin')

@section('content')

<h4 class="mb-4 fw-bold">⚙️ Pengaturan</h4>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Informasi Akun</div>
            <div class="card-body">
                <form method="POST" action="/profile">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}"
                               class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}"
                               class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Ubah Password</div>
            <div class="card-body">
                <form method="POST" action="/password">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-medium">Password Lama</label>
                        <input type="password" name="current_password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Password Baru</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-warning">Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
