@extends('layouts.app')

@section('judul', 'Data Kamar')

@section('content')

<h2>Data Kamar</h2>

<div class="baris-aksi">

    <a href="{{ route('kamar.create') }}" class="tombol">
        + Tambah Kamar
    </a>

    <form method="GET" action="{{ route('kamar.index') }}">
        <input type="text" name="cari"
            value="{{ $cari }}"
            placeholder="Cari data kamar..."
            style="width:230px">

        <button class="tombol" type="submit">Cari</button>

        <a href="{{ route('kamar.index') }}" class="tombol abu">
            Reset
        </a>
    </form>

</div>

<table class="tabel">

    <thead>
        <tr>
            <th>No.</th>
            <th>Nomor Kamar</th>
            <th>Tipe Kamar</th>
            <th>Harga Sewa</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse ($kamars as $kamar)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $kamar->nomor_kamar }}</td>
            <td>{{ $kamar->tipe_kamar }}</td>

            <td>
                Rp{{ number_format($kamar->harga, 0, ',', '.') }}
            </td>

            <td>
                <span class="status {{ $kamar->status == 'Tersedia' ? 'status-tersedia' : 'status-terisi' }}">
                    {{ $kamar->status }}
                </span>
            </td>

            <td>
                <a href="{{ route('kamar.edit', $kamar->id) }}"
                   class="tombol biru">Ubah</a>

                <form action="{{ route('kamar.destroy', $kamar->id) }}"
                      method="POST"
                      style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="tombol merah" type="submit">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="6">Belum ada data kamar.</td>
        </tr>

    @endforelse

    </tbody>

</table>

@endsection