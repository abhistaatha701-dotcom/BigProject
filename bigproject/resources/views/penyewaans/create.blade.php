
@extends('layouts.app')

@section('judul', 'Tambah Penyewaan')

@section('content')

<h2>Tambah Data Penyewaan</h2>

<form action="{{ route('penyewaan.store') }}"
      method="POST" class="form">

    @csrf

    <label>Nama Penghuni</label>
    <select name="penghuni_id" required>
        <option value="">Pilih Penghuni</option>
        @foreach($penghunis as $penghuni)
            <option value="{{ $penghuni->id }}">
                {{ $penghuni->nama }}
            </option>
        @endforeach
    </select>

    <label>Nomor Kamar</label>
    <select name="kamar_id" required>
        <option value="">Pilih Kamar</option>
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}">
                {{ $kamar->nomor_kamar }}
            </option>
        @endforeach
    </select>

    <label>Tanggal Mulai</label>
    <input type="date" name="tanggal_mulai" required>

    <label>Tanggal Selesai</label>
    <input type="date" name="tanggal_selesai" required>

    <label>Status</label>
    <select name="status">
        <option value="Aktif">Aktif</option>
        <option value="Selesai">Selesai</option>
    </select>

    <button type="submit" class="tombol hijau">
        Simpan
    </button>

    <a href="{{ route('penyewaan.index') }}"
       class="tombol abu">Batal</a>

</form>

@endsection
