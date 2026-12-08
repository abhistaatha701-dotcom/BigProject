@extends('layouts.app')

@section('judul', 'Tambah Data Penghuni')

@section('content')

<h2>Tambah Data Penghuni</h2>

<form action="{{ route('penghuni.store') }}"
      method="POST"
      class="form">

    @csrf

    <label>Nama Penghuni</label>
    <input type="text" name="nama"
           value="{{ old('nama') }}"
           placeholder="Masukkan nama">

    @error('nama')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin">

        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>

    </select>

    @error('jenis_kelamin')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Nomor HP</label>
    <input type="text" name="no_hp"
           value="{{ old('no_hp') }}"
           placeholder="Masukkan nomor HP">

    @error('no_hp')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Alamat</label>
    <textarea name="alamat" rows="3"
              placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>

    @error('alamat')
        <div class="error">{{ $message }}</div>
    @enderror

    <br><br>

    <button type="submit" class="tombol">Simpan</button>

    <a href="{{ route('penghuni.index') }}"
       class="tombol abu">Kembali</a>

</form>

@endsection