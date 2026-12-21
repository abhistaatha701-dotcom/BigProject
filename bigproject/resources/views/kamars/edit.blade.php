@extends('layouts.app')

@section('judul', 'Ubah Penyewaan')

@section('content')

<h2>Ubah Data Penyewaan</h2>

<form action="{{ route('penyewaan.update', $penyewaan->id) }}"
      method="POST" class="form">

    @csrf
    @method('PUT')

    <label>Nama Penghuni</label>
    <select name="penghuni_id" required>
        @foreach($penghunis as $penghuni)
            <option value="{{ $penghuni->id }}"
                {{ old('penghuni_id', $penyewaan->penghuni_id) == $penghuni->id ? 'selected' : '' }}>
                {{ $penghuni->nama }}
            </option>
        @endforeach
    </select>
    @error('penghuni_id')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Nomor Kamar</label>
    <select name="kamar_id" required>
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}"
                {{ old('kamar_id', $penyewaan->kamar_id) == $kamar->id ? 'selected' : '' }}>
                {{ $kamar->nomor_kamar }} -
                Rp{{ number_format($kamar->harga, 0, ',', '.') }}
            </option>
        @endforeach
    </select>
    @error('kamar_id')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Tanggal Mulai</label>
    <input type="date"
           name="tanggal_mulai"
           value="{{ old('tanggal_mulai', $penyewaan->tanggal_mulai) }}"
           required>
    @error('tanggal_mulai')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Tanggal Selesai</label>
    <input type="date"
           name="tanggal_selesai"
           value="{{ old('tanggal_selesai', $penyewaan->tanggal_selesai) }}"
           required>
    @error('tanggal_selesai')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Status</label>
    <select name="status" required>
        <option value="Aktif"
            {{ old('status', $penyewaan->status) == 'Aktif' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="Selesai"
            {{ old('status', $penyewaan->status) == 'Selesai' ? 'selected' : '' }}>
            Selesai
        </option>
    </select>
    @error('status')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <button type="submit" class="tombol hijau">
        Simpan Perubahan
    </button>

    <a href="{{ route('penyewaan.index') }}"
       class="tombol abu">Batal</a>

</form>

@endsection
