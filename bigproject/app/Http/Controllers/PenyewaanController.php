<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    // READ
    public function index()
    {
        $penyewaans = Penyewaan::with(['penghuni', 'kamar'])->get();

        return view('penyewaans.index', compact('penyewaans'));
    }

    // CREATE
    public function create()
    {
        $kamars = Kamar::where('status', 'Tersedia')->get();
        $penghunis = Penghuni::all();

        return view('penyewaans.create',
            compact('kamars', 'penghunis'));
    }

    // CREATE - Menyimpan data
    public function store(Request $request)
    {
        $data = $request->validate([
            'penghuni_id' => 'required|exists:penghunis,id',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required',
        ]);

        Penyewaan::create($data);

        Kamar::find($data['kamar_id'])
            ->update(['status' => 'Terisi']);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil ditambahkan!');
    }

    // UPDATE - Menampilkan form
    public function edit(Penyewaan $penyewaan)
    {
        $kamars = Kamar::all();
        $penghunis = Penghuni::all();

        return view('penyewaans.edit',
            compact('penyewaan', 'kamars', 'penghunis'));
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

        $penyewaan->update($data);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil diubah!');
    }

    // DELETE
    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data penyewaan berhasil dihapus!');
    }
}
