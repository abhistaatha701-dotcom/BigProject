@extends('layouts.app')

@section('judul', 'Data Kamar')

@section('content')

<h2>Data Kamar</h2>

@if(session('success'))
    <div class="alert-sukses">
        {{ session('success') }}
    </div>
@endif

<div class="baris-aksi">
    <a href="{{ route('kamar.create') }}" class="tombol hijau">
        + Tambah Kamar
    </a>

    <form method="GET" action="{{ route('kamar.index') }}">
        <input type="text" name="cari" placeholder="Cari kamar / tipe / status..."
               value="{{ $cari ?? request('cari') }}">
    </form>
</div>

<table class="tabel">
    <tr>
        <th>No</th>
        <th>Nomor Kamar</th>
        <th>Tipe Kamar</th>
        <th>Harga</th>
        <th>Fasilitas</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse($kamars as $kamar)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $kamar->nomor_kamar }}</td>
        <td>{{ $kamar->tipe_kamar }}</td>
        <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
        <td>{{ $kamar->fasilitas ?? '-' }}</td>
        <td>{{ $kamar->status }}</td>
        <td>
            <a href="{{ route('kamar.edit', $kamar->id) }}"
               class="tombol biru">Ubah</a>

            <form action="{{ route('kamar.destroy', $kamar->id) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="tombol merah"
                    onclick="return confirm('Hapus data kamar?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7">Tidak ada data kamar.</td>
    </tr>
    @endforelse
</table>

@endsection
