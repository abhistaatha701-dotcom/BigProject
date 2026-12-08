<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $penghunis = Penghuni::when($cari, function ($query) use ($cari) {
            $query->where('nama', 'like', "%{$cari}%")
                  ->orWhere('no_hp', 'like', "%{$cari}%")
                  ->orWhere('alamat', 'like', "%{$cari}%");
        })->latest()->get();

        return view('penghunis.index', compact('penghunis', 'cari'));
    }

    public function create()
    {
        return view('penghunis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Penghuni::create($data);

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghunis.edit', compact('penghuni'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $penghuni->update($data);

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diubah.');
    }

    public function destroy(Penghuni $penghuni)
    {
        if ($penghuni->penyewaans()->exists()) {
            return redirect()->route('penghuni.index')
                ->with('error', 'Penghuni tidak dapat dihapus karena memiliki riwayat penyewaan.');
        }

        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}