@extends('layouts.app')

@section('judul', 'Ubah Data Penghuni')

@section('content')

<h2>Ubah Data Penghuni</h2>

<form action="{{ route('penghuni.update', $penghuni->id) }}"
      method="POST"
      class="form">

    @csrf
    @method('PUT')

    <label>Nama Penghuni</label>
    <input type="text" name="nama"
           value="{{ old('nama', $penghuni->nama) }}">

    @error('nama')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin">

        <option value="Laki-laki"
            {{ old('jenis_kelamin', $penghuni->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
            Laki-laki
        </option>

        <option value="Perempuan"
            {{ old('jenis_kelamin', $penghuni->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
            Perempuan
        </option>

    </select>

    @error('jenis_kelamin')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Nomor HP</label>
    <input type="text" name="no_hp"
           value="{{ old('no_hp', $penghuni->no_hp) }}">

    @error('no_hp')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Alamat</label>
    <textarea name="alamat" rows="3">{{ old('alamat', $penghuni->alamat) }}</textarea>

    @error('alamat')
        <div class="error">{{ $message }}</div>
    @enderror

    <br><br>

    <button type="submit" class="tombol">
        Simpan Perubahan
    </button>

    <a href="{{ route('penghuni.index') }}"
       class="tombol abu">Kembali</a>

</form>

@endsection