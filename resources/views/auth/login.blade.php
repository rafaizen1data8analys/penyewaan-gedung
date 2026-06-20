<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>PT. IZ - Building Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    min-height:100vh;
    background:
    linear-gradient(
    135deg,
    #0f172a,
    #1e3a8a
    );
    overflow:hidden;
    position:relative;
}

body::before{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    background:#2563eb;
    filter:blur(180px);
    opacity:.25;
    top:-100px;
    left:-100px;
}

body::after{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    background:#facc15;
    filter:blur(180px);
    opacity:.15;
    bottom:-150px;
    right:-150px;
}

.login-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px;
}

.login-card{
    width:100%;
    max-width:1100px;
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(25px);
    border-radius:30px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.1);
    box-shadow:0 25px 60px rgba(0,0,0,.3);
}

.left-panel{
    color:white;
    padding:60px;
}

.left-panel h1{
    font-size:3rem;
    font-weight:800;
}

.left-panel p{
    color:#cbd5e1;
}

.stat-card{
    background:rgba(255,255,255,.08);
    border-radius:15px;
    padding:15px;
    text-align:center;
}

.stat-card h3{
    color:#facc15;
    font-weight:700;
}

.right-panel{
    background:white;
    padding:60px;
}

.logo{
    width:90px;
    height:90px;
    background:linear-gradient(
    135deg,
    #2563eb,
    #3b82f6
    );
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    color:white;
    font-size:35px;
}

.form-control{
    height:58px;
    border-radius:14px;
}

.btn-login{
    height:58px;
    border-radius:14px;
    border:none;
    background:linear-gradient(
    135deg,
    #2563eb,
    #3b82f6
    );
    font-weight:700;
}

.btn-login:hover{
    transform:translateY(-2px);
}

.demo{
    background:#f8fafc;
    border-radius:12px;
    padding:15px;
}

</style>

</head>
<body>

<div class="login-wrapper">

<div class="login-card">

<div class="row g-0">

<div class="col-lg-6">

<div class="left-panel">

<h1>
PT. IZ
</h1>

<h4>
Building Management System
</h4>

<p class="mt-3">

Kelola penyewaan gedung,
booking acara, laporan dan
manajemen operasional dalam
satu platform.

</p>

<div class="row mt-5 g-3">

<div class="col-4">

<div class="stat-card">

<h3>120+</h3>

Gedung

</div>

</div>

<div class="col-4">

<div class="stat-card">

<h3>5000+</h3>

Booking

</div>

</div>

<div class="col-4">

<div class="stat-card">

<h3>98%</h3>

Puas

</div>

</div>

</div>

</div>

</div>

<div class="col-lg-6">

<div class="right-panel">

<div class="text-center">

<div class="logo">

<i class="bi bi-buildings-fill"></i>

</div>

<h3 class="mt-3 fw-bold">

Selamat Datang

</h3>

<p class="text-muted">

Silakan login ke akun Anda

</p>

</div>

<form method="POST" action="{{ route('login') }}">

@csrf

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
name="remember">

<label class="form-check-label">

Remember Me

</label>

</div>

<button
type="submit"
class="btn btn-primary btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login Sekarang

</button>

</form>

<div class="demo mt-4">

<b>Akun Demo</b>

<hr>

Admin :
admin@gmail.com

<br>

Owner :
owner@gmail.com

</div>

<div class="text-center mt-4">
    <span class="text-muted" style="font-size:0.9rem;">Belum punya akun?</span>
    <a href="/register" class="fw-bold ms-1" style="font-size:0.9rem;">Daftar di sini</a>
</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>