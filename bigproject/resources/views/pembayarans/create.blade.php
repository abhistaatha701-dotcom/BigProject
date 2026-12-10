@extends('layouts.app')

@section('judul', 'Tambah Data Pembayaran')

@section('content')

<h2>Tambah Data Pembayaran</h2>

<form action="{{ route('pembayaran.store') }}"
      method="POST"
      class="form">

    @csrf

    <label>Penghuni dan Kamar</label>

    <select name="penyewaan_id">

        <option value="">-- Pilih Penyewaan --</option>

        @foreach ($penyewaans as $penyewaan)

            <option value="{{ $penyewaan->id }}"
                {{ old('penyewaan_id') == $penyewaan->id ? 'selected' : '' }}>

                {{ $penyewaan->penghuni->nama }}
                -
                {{ $penyewaan->kamar->nomor_kamar }}

            </option>

        @endforeach

    </select>

    @error('penyewaan_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Periode Pembayaran</label>

    <input type="text" name="periode"
           value="{{ old('periode') }}"
           placeholder="Contoh: Desember 2026">

    @error('periode')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Jumlah Pembayaran</label>

    <input type="number" name="jumlah_bayar"
           min="0" value="{{ old('jumlah_bayar') }}">

    @error('jumlah_bayar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Tanggal Pembayaran</label>

    <input type="date" name="tanggal_bayar"
           value="{{ old('tanggal_bayar') }}">

    @error('tanggal_bayar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Status Pembayaran</label>

    <select name="status">

        <option value="Belum Lunas">Belum Lunas</option>
        <option value="Lunas">Lunas</option>

    </select>

    @error('status')
        <div class="error">{{ $message }}</div>
    @enderror

    <br><br>

    <button type="submit" class="tombol">Simpan</button>

    <a href="{{ route('pembayaran.index') }}"
       class="tombol abu">Kembali</a>

</form>

@endsection