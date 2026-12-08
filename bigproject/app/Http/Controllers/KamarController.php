<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $kamars = Kamar::when($cari, function ($query) use ($cari) {
            $query->where('nomor_kamar', 'like', "%{$cari}%")
                  ->orWhere('tipe_kamar', 'like', "%{$cari}%")
                  ->orWhere('status', 'like', "%{$cari}%");
        })->latest()->get();

        return view('kamars.index', compact('kamars', 'cari'));
    }

    public function create()
    {
        return view('kamars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_kamar' => 'required|string|max:20|unique:kamars,nomor_kamar',
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => ['required', Rule::in(['Tersedia', 'Terisi'])],
        ]);

        Kamar::create($data);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamars.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $request->validate([
            'nomor_kamar' => [
                'required', 'string', 'max:20',
                Rule::unique('kamars', 'nomor_kamar')->ignore($kamar->id),
            ],
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => ['required', Rule::in(['Tersedia', 'Terisi'])],
        ]);

        $kamar->update($data);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil diubah.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penyewaans()->exists()) {
            return redirect()->route('kamar.index')
                ->with('error', 'Kamar tidak dapat dihapus karena memiliki riwayat penyewaan.');
        }

        $kamar->delete();

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}