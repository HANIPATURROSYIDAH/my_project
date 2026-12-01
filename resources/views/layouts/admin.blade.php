
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - SMP Alam NWDI')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            color: #26352d;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 230px;
            background: #0f5132;
            color: white;
            padding: 20px;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ffffff30;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand h3 {
            font-size: 14px;
        }

        .brand p {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.8;
        }

        .menu {
            margin-top: 25px;
        }

        .menu a,
        .menu button {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 7px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: white;
            text-decoration: none;
            text-align: left;
            font-size: 13px;
            cursor: pointer;
        }

        .menu a:hover,
        .menu a.active,
        .menu button:hover {
            background: #176b4d;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .admin-header h2 {
            color: #174c35;
            font-size: 22px;
        }

        .admin-header p {
            color: #7b8980;
            font-size: 13px;
            margin-top: 5px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: bold;
        }

        @media (max-width: 650px) {
            .dashboard {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .menu {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .menu a,
            .menu button {
                width: auto;
                white-space: nowrap;
            }

            .menu form {
                flex-shrink: 0;
            }

            .main {
                padding: 20px 15px;
            }
        }

        /* ===== KOMPONEN HALAMAN ADMIN ===== */

        .container-fluid {
            width: 100%;
        }

        .mb-4 { margin-bottom: 24px; }
        .mb-3 { margin-bottom: 16px; }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .gap-2 { gap: 8px; }

        .card {
            background: white;
            border: 1px solid #e5ebe7;
            border-radius: 12px;
        }

        .card-body {
            padding: 24px;
        }

        .border-0 { border: none; }

        .shadow-sm {
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-success {
            background: #176b4d;
            color: white;
        }

        .btn-secondary {
            background: #e8eeea;
            color: #26352d;
        }

        .btn-warning {
            background: #f0c45b;
            color: #26352d;
        }

        .btn-danger {
            background: #dc5555;
            color: white;
        }

        .btn:hover {
            opacity: .85;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 14px 12px;
            border-bottom: 1px solid #e9eeeb;
            text-align: left;
            font-size: 13px;
        }

        .table th {
            color: #176b4d;
            background: #f4f7f5;
        }

        .align-middle td {
            vertical-align: middle;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce4df;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #176b4d;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e5f4e9;
            color: #176b4d;
        }

        .text-danger { color: #dc5555; }
        .text-center { text-align: center; }
        .py-4 { padding-top: 24px; padding-bottom: 24px; }
        .d-inline { display: inline; }

        @media (max-width: 650px) {
            .d-flex {
                flex-wrap: wrap;
            }

            .card-body {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo_sekolah.jpeg') }}" alt="Logo Sekolah">

            <div>
                <h3>SMP Alam NWDI</h3>
                <p>Panel Administrator</p>
            </div>
        </div>

        
        <nav class="menu">

            <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                ▦ Dashboard
            </a>

            <a href="{{ route('admin.berita.index') }}"
            class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                ▤ Berita
            </a>

            <a href="{{ route('admin.agenda.index') }}"
            class="{{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                ▧ Agenda
            </a>

            <a href="{{ route('admin.galeri.index') }}"
            class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                ▧ Galeri
            </a>

            <a href="{{ url('/admin/ekstrakurikuler') }}"
            class="{{ request()->is('admin/ekstrakurikuler*') ? 'active' : '' }}">
                ✿ Ekstrakurikuler
            </a>

            <a href="{{ route('admin.page', 'pengaturan') }}"
            class="{{ request()->is('admin/pengaturan') ? 'active' : '' }}">
                ⚙ Pengaturan
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">↪ Logout</button>
            </form>

        </nav>

    </aside>

    <main class="main">

        @yield('content')

    </main>

</div>

@stack('scripts')

</body>
</html>
