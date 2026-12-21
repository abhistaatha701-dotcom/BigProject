@extends('layouts.app')

@section('judul', 'Ubah Kamar')

@section('content')

<h2>Ubah Data Kamar</h2>

<form action="{{ route('kamar.update', $kamar->id) }}" method="POST" class="form">
    @csrf
    @method('PUT')

    <label>Nomor Kamar</label>
    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" maxlength="20" required>
    @error('nomor_kamar')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Tipe Kamar</label>
    <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" maxlength="50" required>
    @error('tipe_kamar')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Harga</label>
    <input type="number" name="harga" value="{{ old('harga', $kamar->harga) }}" min="0" required>
    @error('harga')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Fasilitas</label>
    <input type="text" name="fasilitas" value="{{ old('fasilitas', $kamar->fasilitas) }}">
    @error('fasilitas')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Status</label>
    <select name="status" required>
        <option value="Tersedia" {{ old('status', $kamar->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
        <option value="Terisi" {{ old('status', $kamar->status) == 'Terisi' ? 'selected' : '' }}>Terisi</option>
    </select>
    @error('status')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <div style="margin-top: 12px;">
        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('kamar.index') }}">Batal</a>
    </div>
</form>

@endsection
