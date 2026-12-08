@extends('layouts.app')

@section('judul', 'Ubah Data Kamar')

@section('content')

<h2>Ubah Data Kamar</h2>

<form action="{{ route('kamar.update', $kamar->id) }}"
      method="POST"
      class="form">

    @csrf
    @method('PUT')

    <label>Nomor Kamar</label>
    <input type="text" name="nomor_kamar"
           value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}">

    @error('nomor_kamar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Tipe Kamar</label>
    <select name="tipe_kamar">

        <option value="Standar"
            {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Standar' ? 'selected' : '' }}>
            Standar
        </option>

        <option value="VIP"
            {{ old('tipe_kamar', $kamar->tipe_kamar) == 'VIP' ? 'selected' : '' }}>
            VIP
        </option>

    </select>

    @error('tipe_kamar')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Harga Sewa per Bulan</label>
    <input type="number" name="harga"
           value="{{ old('harga', $kamar->harga) }}"
           min="0">

    @error('harga')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Fasilitas</label>
    <textarea name="fasilitas" rows="3">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>

    @error('fasilitas')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Status Kamar</label>
    <select name="status">

        <option value="Tersedia"
            {{ old('status', $kamar->status) == 'Tersedia' ? 'selected' : '' }}>
            Tersedia
        </option>

        <option value="Terisi"
            {{ old('status', $kamar->status) == 'Terisi' ? 'selected' : '' }}>
            Terisi
        </option>

    </select>

    @error('status')
        <div class="error">{{ $message }}</div>
    @enderror

    <br><br>

    <button type="submit" class="tombol">
        Simpan Perubahan
    </button>

    <a href="{{ route('kamar.index') }}"
       class="tombol abu">Kembali</a>

</form>

@endsection