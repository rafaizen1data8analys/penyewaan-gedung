<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - PT. IZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #212529;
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
            margin-bottom: 4px;
        }

        .sidebar .role-badge {
            display: inline-block;
            background: #dc3545;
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
            color: #adb5bd;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #343a40;
            color: #fff;
        }

        .sidebar hr {
            border-color: #343a40;
            margin: 16px 0;
        }

        .sidebar .logout-btn {
            background: none;
            border: none;
            color: #adb5bd;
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
        <span class="role-badge">ADMIN</span>

        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
            📊 Dashboard
        </a>

        <a href="/admin/lantai"
            class="{{ request()->is('admin/lantai*') ? 'active' : '' }}">
            🏢 Data Lantai
        </a>

        <a href="/admin/booking"
            class="{{ request()->is('admin/booking*') ? 'active' : '' }}">
            📅 Booking
        </a>

        <a href="/admin/pelanggan"
            class="{{ request()->is('admin/pelanggan') ? 'active' : '' }}">
            👥 Pelanggan
        </a>

        <a href="/admin/laporan"
            class="{{ request()->is('admin/laporan') ? 'active' : '' }}">
            📄 Laporan
        </a>

        <a href="/admin/pengaturan"
            class="{{ request()->is('admin/pengaturan') ? 'active' : '' }}">
            ⚙️ Pengaturan
        </a>

        <hr>
        <div style="font-size:0.8rem;color:#6c757d;padding:0 12px;margin-bottom:8px;">
            👤 {{ auth()->user()->name ?? 'Admin' }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                style="background:none;border:none;color:white;cursor:pointer;">
                🚪 Logout
            </button>
        </form>
    </div>

    <div class="content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>