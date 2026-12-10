
@extends('layouts.app')

@section('judul', 'Data Pembayaran')

@section('content')

<h2>Data Pembayaran</h2>

<div class="baris-aksi">

    <a href="{{ route('pembayaran.create') }}"
       class="tombol hijau">
        + Tambah Pembayaran
    </a>

    <form action="{{ route('pembayaran.index') }}" method="GET">
        <input type="text"
               name="cari"
               placeholder="Cari nama penghuni atau nomor kamar..."
               value="{{ $cari }}">
    </form>

</div>

<table class="tabel">

    <thead>
        <tr>
            <th>No</th>
            <th>Nama Penghuni</th>
            <th>Nomor Kamar</th>
            <th>Periode</th>
            <th>Jumlah Bayar</th>
            <th>Tanggal Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        @forelse($pembayarans as $pembayaran)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                {{ $pembayaran->penyewaan->penghuni->nama ?? '-' }}
            </td>

            <td>
                {{ $pembayaran->penyewaan->kamar->nomor_kamar ?? '-' }}
            </td>

            <td>{{ $pembayaran->periode }}</td>

            <td>
                Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
            </td>

            <td>{{ $pembayaran->tanggal_bayar ?? '-' }}</td>

            <td>{{ $pembayaran->status }}</td>

            <td>

                <a href="{{ route('pembayaran.edit', $pembayaran->id) }}"
                   class="tombol biru">
                    Ubah
                </a>

                <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="tombol merah"
                            onclick="return confirm('Yakin ingin menghapus pembayaran?')">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>
            <td colspan="8" style="text-align:center">
                Belum ada data pembayaran.
            </td>
        </tr>

        @endforelse

    </tbody>

</table>

@endsection
