<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Owner - PT. IZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #1a3c5e;
            position: fixed;
            color: white;
            padding: 20px;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #fff;
        }

        .sidebar .role-badge {
            display: inline-block;
            background: #f0a500;
            color: #fff;
            font-size: 0.7rem;
            padding: 2px 10px;
            border-radius: 20px;
            margin-bottom: 24px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #b0c4de;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2a5298;
            color: #fff;
        }

        .sidebar hr {
            border-color: #2a4a6e;
            margin: 16px 0;
        }

        .sidebar .logout-btn {
            background: none;
            border: none;
            color: #b0c4de;
            padding: 10px 12px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .logout-btn:hover {
            background: #c0392b;
            color: #fff;
        }

        .content {
            margin-left: 270px;
            padding: 30px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand">🏛️ PT. IZ</div>
        <span class="role-badge">OWNER</span>

        <a href="/owner" class="{{ request()->is('owner') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="/owner/statistik" class="{{ request()->is('owner/statistik') ? 'active' : '' }}">
            📈 Statistik
        </a>
        <a href="/owner/laporan-booking" class="{{ request()->is('owner/laporan-booking') ? 'active' : '' }}">
            📋 Laporan Booking
        </a>
        <a href="/owner/laporan-pendapatan" class="{{ request()->is('owner/laporan-pendapatan') ? 'active' : '' }}">
            💰 Laporan Pendapatan
        </a>
        <a href="/owner/gedung" class="{{ request()->is('owner/gedung') ? 'active' : '' }}">
            🏢 Data lantai
        </a>

        <hr>
        <div style="font-size:0.8rem; color:#7a9abf; padding: 0 12px; margin-bottom:8px;">
            👤 {{ auth()->user()->name }}
        </div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>

    <div class="content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>