@extends('layouts.app')

@section('judul', 'Data Penyewaan')

@section('content')

<h2>Data Penyewaan</h2>

@if (session('error'))
    <div style="padding:10px 14px; margin-bottom:12px; border:1px solid #dc2626; background:#fef2f2; color:#991b1b; border-radius:6px;">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div style="padding:10px 14px; margin-bottom:12px; border:1px solid #16a34a; background:#f0fdf4; color:#166534; border-radius:6px;">
        {{ session('success') }}
    </div>
@endif

<div class="baris-aksi">
    <a href="{{ route('penyewaan.create') }}" class="tombol hijau">
        + Tambah Penyewaan
    </a>

    <form method="GET" action="{{ route('penyewaan.index') }}">
        <input type="text" name="cari" placeholder="Cari Data..."
               value="{{ request('cari') }}">
    </form>
</div>

<table class="tabel">
    <tr>
        <th>No</th>
        <th>Penghuni</th>
        <th>Nomor Kamar</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($penyewaans as $penyewaan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $penyewaan->penghuni->nama }}</td>
        <td>{{ $penyewaan->kamar->nomor_kamar }}</td>
        <td>{{ $penyewaan->tanggal_mulai }}</td>
        <td>{{ $penyewaan->tanggal_selesai }}</td>
        <td>{{ $penyewaan->status }}</td>
        <td>
            <a href="{{ route('penyewaan.edit', $penyewaan->id) }}"
               class="tombol biru">Ubah</a>

            <form action="{{ route('penyewaan.destroy', $penyewaan->id) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="tombol merah"
                    onclick="return confirm('Hapus data penyewaan?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
