@extends('layouts.app')

@section('judul', 'Beranda')

@section('content')

<h2>Selamat Datang di Sistem Informasi Kost</h2>

<div class="dashboard">

    <div class="kartu">
        <h3>Jumlah Kamar</h3>
        <p>{{ $jumlahKamar }}</p>
    </div>

    <div class="kartu">
        <h3>Kamar Terisi</h3>
        <p>{{ $kamarTerisi }}</p>
    </div>

    <div class="kartu">
        <h3>Kamar Tersedia</h3>
        <p>{{ $kamarTersedia }}</p>
    </div>

</div>

@endsection
