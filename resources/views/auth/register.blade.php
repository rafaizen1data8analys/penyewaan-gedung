<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - PT. IZ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    display: flex; align-items: center; justify-content: center;
    padding: 30px;
}
.card {
    width: 100%; max-width: 480px;
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,.1);
    box-shadow: 0 25px 60px rgba(0,0,0,.3);
}
.logo {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border-radius: 50%; display: flex;
    align-items: center; justify-content: center;
    margin: auto; color: white; font-size: 28px;
}
.form-control { height: 52px; border-radius: 12px; }
.btn-daftar {
    height: 52px; border-radius: 12px; border: none;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    font-weight: 700; transition: transform .2s;
}
.btn-daftar:hover { transform: translateY(-2px); }
</style>
</head>
<body>

<div class="card">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <div class="logo"><i class="bi bi-person-plus-fill"></i></div>
            <h4 class="mt-3 fw-bold">Buat Akun Baru</h4>
            <p class="text-muted small">Daftar untuk mulai booking gedung</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-medium">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control" placeholder="Masukkan nama lengkap" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control" placeholder="contoh@email.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Password</label>
                <input type="password" name="password"
                       class="form-control" placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-daftar w-100 text-white">
                <i class="bi bi-person-check-fill me-1"></i> Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-muted small">Sudah punya akun?</span>
            <a href="/login" class="fw-bold ms-1 small">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>
