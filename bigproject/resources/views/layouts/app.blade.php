<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('judul', 'Sistem Informasi Kost')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f7;
            color: #222;
        }

        nav {
            background: #078b4b;
            color: white;
            padding: 16px 25px;
        }

        .nav-atas {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .merek {
            font-size: 21px;
            font-weight: bold;
        }

        .menu {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-top: 13px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            padding: 9px 13px;
            border-radius: 5px;
        }

        .menu a:hover,
        .menu a.aktif {
            background: rgba(255,255,255,.20);
        }

        .container {
            padding: 25px;
            max-width: 1500px;
            margin: auto;
        }

        h2 {
            margin-top: 0;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 20px;
        }

        .kotak {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 20px;
        }

        .angka {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
        }

        .baris-aksi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 15px 0 10px;
        }

        .tombol {
            display: inline-block;
            border: 0;
            border-radius: 4px;
            padding: 9px 13px;
            background: #078b4b;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .biru { background: #0d6efd; }
        .merah { background: #dc3545; }
        .abu { background: #6c757d; }

        .tabel {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 12px;
        }

        .tabel th,
        .tabel td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: left;
        }

        .tabel th {
            background: #e9ecef;
        }

        .form {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            max-width: 650px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font: inherit;
        }

        .pesan {
            padding: 11px;
            margin-bottom: 15px;
            border-radius: 4px;
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            color: #b02a37;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 15px;
            font-size: 13px;
            background: #e9ecef;
        }

        .status-tersedia,
        .status-lunas {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-terisi,
        .status-belum-lunas {
            background: #f8d7da;
            color: #842029;
        }

        @media (max-width: 700px) {
            .ringkasan {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 15px;
            }

            .tabel {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="nav-atas">
        <div class="merek">Sistem Informasi Kost</div>
        <div>Admin</div>
    </div>

    <div class="menu">
        <a class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}"
           href="{{ route('dashboard') }}">Beranda</a>

        <a class="{{ request()->routeIs('kamar.*') ? 'aktif' : '' }}"
           href="{{ route('kamar.index') }}">Data Kamar</a>

        <a class="{{ request()->routeIs('penghuni.*') ? 'aktif' : '' }}"
           href="{{ route('penghuni.index') }}">Data Penghuni</a>

        <a class="{{ request()->routeIs('penyewaan.*') ? 'aktif' : '' }}"
           href="{{ route('penyewaan.index') }}">Data Penyewaan</a>

        <a class="{{ request()->routeIs('pembayaran.*') ? 'aktif' : '' }}"
           href="{{ route('pembayaran.index') }}">Data Pembayaran</a>
    </div>
</nav>

<main class="container">

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="pesan" style="background:#f8d7da;color:#842029">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>