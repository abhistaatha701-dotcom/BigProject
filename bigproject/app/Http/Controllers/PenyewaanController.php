<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    // READ - Menampilkan data penyewaan
    public function index(Request $request)
    {
        $query = Penyewaan::with(['penghuni', 'kamar']);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('penghuni', fn ($q) => $q->where('nama', 'like', "%{$cari}%"));
        }

        $penyewaans = $query->get();

        return view('penyewaans.index', compact('penyewaans'));
    }

    // CREATE - Menampilkan form tambah
    public function create()
    {
        $kamars = Kamar::where('status', 'Tersedia')->get();
        $penghunis = Penghuni::all();

        return view('penyewaans.create', compact(
            'kamars',
            'penghunis'
        ));
    }

    // STORE - Menyimpan data penyewaan
    public function store(Request $request)
    {
        $data = $request->validate([
            'penghuni_id' => 'required|exists:penghunis,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required',
        ]);

        // Mengambil harga dari data kamar
        $kamar = Kamar::findOrFail($data['kamar_id']);
        $data['harga_sewa'] = $kamar->harga;

        // Menyimpan penyewaan
        Penyewaan::create($data);

        // Mengubah status kamar menjadi terisi
        $kamar->update([
            'status' => 'Terisi'
        ]);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil ditambahkan!');
    }

    // EDIT - Menampilkan form ubah
    public function edit(Penyewaan $penyewaan)
    {
        $kamars = Kamar::all();
        $penghunis = Penghuni::all();

        return view('penyewaans.edit', compact(
            'penyewaan',
            'kamars',
            'penghunis'
        ));
    }

    // UPDATE - Menyimpan perubahan
    public function update(Request $request, Penyewaan $penyewaan)
    {
        $data = $request->validate([
            'penghuni_id' => 'required|exists:penghunis,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required',
        ]);

        // Mengambil kamar yang dipilih
        $kamarBaru = Kamar::findOrFail($data['kamar_id']);

        // Mengembalikan status kamar lama jika kamar berubah
        if ($penyewaan->kamar_id != $data['kamar_id']) {
            Kamar::findOrFail($penyewaan->kamar_id)
                ->update(['status' => 'Tersedia']);
        }

        // Menyesuaikan harga sewa dengan harga kamar
        $data['harga_sewa'] = $kamarBaru->harga;

        // Memperbarui data penyewaan
        $penyewaan->update($data);

        // Menyesuaikan status kamar dengan status penyewaan
        $statusKamar = $data['status'] === 'Selesai' ? 'Tersedia' : 'Terisi';
        $kamarBaru->update(['status' => $statusKamar]);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil diubah!');
    }

    // DELETE - Menghapus data penyewaan
    public function destroy(Penyewaan $penyewaan)
    {
        // Mengembalikan status kamar menjadi tersedia
        Kamar::findOrFail($penyewaan->kamar_id)
            ->update(['status' => 'Tersedia']);

        // Menghapus data penyewaan
        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil dihapus!');
    }
}
