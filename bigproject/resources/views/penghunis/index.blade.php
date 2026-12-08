@extends('layouts.app')

@section('judul', 'Data Penghuni')

@section('content')

<h2>Data Penghuni</h2>

<div class="baris-aksi">

    <a href="{{ route('penghuni.create') }}" class="tombol">
        + Tambah Penghuni
    </a>

    <form method="GET" action="{{ route('penghuni.index') }}">

        <input type="text" name="cari"
               value="{{ $cari }}"
               placeholder="Cari data penghuni..."
               style="width:230px">

        <button class="tombol" type="submit">Cari</button>

        <a href="{{ route('penghuni.index') }}"
           class="tombol abu">Reset</a>

    </form>

</div>

<table class="tabel">

    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>No. HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse ($penghunis as $penghuni)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $penghuni->nama }}</td>
            <td>{{ $penghuni->jenis_kelamin }}</td>
            <td>{{ $penghuni->no_hp }}</td>
            <td>{{ $penghuni->alamat }}</td>

            <td>
                <a href="{{ route('penghuni.edit', $penghuni->id) }}"
                   class="tombol biru">Ubah</a>

                <form action="{{ route('penghuni.destroy', $penghuni->id) }}"
                      method="POST"
                      style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus penghuni ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="tombol merah">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="6">Belum ada data penghuni.</td>
        </tr>

    @endforelse

    </tbody>

</table>

@endsection