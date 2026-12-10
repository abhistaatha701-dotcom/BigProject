<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan data pembayaran
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $pembayarans = Pembayaran::with([
            'penyewaan.penghuni',
            'penyewaan.kamar'
        ])
        ->when($cari, function ($query) use ($cari) {

            $query->where(function ($q) use ($cari) {

                $q->where('periode', 'like', "%{$cari}%")
                  ->orWhere('status', 'like', "%{$cari}%")
                  ->orWhereHas('penyewaan.penghuni', function ($p) use ($cari) {
                      $p->where('nama', 'like', "%{$cari}%");
                  })
                  ->orWhereHas('penyewaan.kamar', function ($k) use ($cari) {
                      $k->where('nomor_kamar', 'like', "%{$cari}%");
                  });

            });

        })
        ->latest()
        ->get();

        return view('pembayarans.index', compact(
            'pembayarans',
            'cari'
        ));
    }

    // Form tambah pembayaran
    public function create()
    {
        $penyewaans = Penyewaan::with([
            'penghuni',
            'kamar'
        ])
        ->where('status', 'Aktif')
        ->get();

        return view('pembayarans.create', compact('penyewaans'));
    }

    // Menyimpan pembayaran
    public function store(Request $request)
    {
        $data = $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'periode' => 'required|string|max:30',
            'jumlah_bayar' => 'required|integer|min:0',
            'tanggal_bayar' => 'nullable|date',
            'status' => 'required|in:Belum Lunas,Lunas',
        ]);

        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    // Form edit pembayaran
    public function edit(Pembayaran $pembayaran)
    {
        $penyewaans = Penyewaan::with([
            'penghuni',
            'kamar'
        ])->get();

        return view('pembayarans.edit', compact(
            'pembayaran',
            'penyewaans'
        ));
    }

    // Memperbarui pembayaran
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'periode' => 'required|string|max:30',
            'jumlah_bayar' => 'required|integer|min:0',
            'tanggal_bayar' => 'nullable|date',
            'status' => 'required|in:Belum Lunas,Lunas',
        ]);

        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil diubah.');
    }

    // Menghapus pembayaran
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
