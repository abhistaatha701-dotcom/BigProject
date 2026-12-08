
@extends('layouts.app')

@section('judul', 'Ubah Penyewaan')

@section('content')

<h2>Ubah Data Penyewaan</h2>

<form action="{{ route('penyewaan.update', $penyewaan->id) }}"
      method="POST" class="form">

    @csrf
    @method('PUT')

    <label>Nama Penghuni</label>
    <select name="penghuni_id">
        @foreach($penghunis as $penghuni)
            <option value="{{ $penghuni->id }}"
                {{ $penyewaan->penghuni_id == $penghuni->id ? 'selected' : '' }}>
                {{ $penghuni->nama }}
            </option>
        @endforeach
    </select>

    <label>Nomor Kamar</label>
    <select name="kamar_id">
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}"
                {{ $penyewaan->kamar_id == $kamar->id ? 'selected' : '' }}>
                {{ $kamar->nomor_kamar }}
            </option>
        @endforeach
    </select>

    <label>Tanggal Mulai</label>
    <input type="date" name="tanggal_mulai"
        value="{{ $penyewaan->tanggal_mulai }}">

    <label>Tanggal Selesai</label>
    <input type="date" name="tanggal_selesai"
        value="{{ $penyewaan->tanggal_selesai }}">

    <label>Status</label>
    <select name="status">
        <option value="Aktif"
            {{ $penyewaan->status == 'Aktif' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="Selesai"
            {{ $penyewaan->status == 'Selesai' ? 'selected' : '' }}>
            Selesai
        </option>
    </select>

    <button type="submit" class="tombol hijau">
        Simpan Perubahan
    </button>

    <a href="{{ route('penyewaan.index') }}"
       class="tombol abu">Batal</a>

</form>

@endsection
