@extends('layouts.app')

@section('judul', 'Tambah Data Kamar')

@section('content')

<h2>Tambah Data Kamar</h2>

<form action="{{ route('kamar.store') }}"
      method="POST"
      class="form">

    @csrf

    <label>Nomor Kamar</label>
    <input type="text" name="nomor_kamar"
           value="{{ old('nomor_kamar') }}"
           placeholder="Contoh: K-01">

    @error('nomor_kamar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Tipe Kamar</label>
    <select name="tipe_kamar">
        <option value="">-- Pilih Tipe Kamar --</option>

        <option value="Standar">Standar</option>
        <option value="VIP">VIP</option>
    </select>

    @error('tipe_kamar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Harga Sewa per Bulan</label>
    <input type="number" name="harga"
           value="{{ old('harga') }}"
           min="0"
           placeholder="Contoh: 500000">

    @error('harga')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Fasilitas</label>
    <textarea name="fasilitas" rows="3"
              placeholder="Contoh: AC, WiFi, kamar mandi">{{ old('fasilitas') }}</textarea>

    @error('fasilitas')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Status Kamar</label>
    <select name="status">
        <option value="Tersedia">Tersedia</option>
        <option value="Terisi">Terisi</option>
    </select>

    @error('status')
        <div class="error">{{ $message }}</div>
    @enderror

    <br><br>

    <button type="submit" class="tombol">Simpan</button>

    <a href="{{ route('kamar.index') }}"
       class="tombol abu">Kembali</a>

</form>

@endsection