<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('judul') - Sistem Informasi Kost</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="logo">Sistem Informasi Kost</div>

        <div class="menu">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('kamar.index') }}">Data Kamar</a>
            <a href="{{ route('penghuni.index') }}">Data Penghuni</a>
            <a href="{{ route('penyewaan.index') }}">Data Penyewaan</a>
            <a href="{{ route('pembayaran.index') }}">Data Pembayaran</a>
        </div>

        <a href="#" class="keluar">Keluar</a>
    </nav>

    <main class="container">

        @if(session('success'))
            <div class="pesan sukses">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="pesan gagal">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>