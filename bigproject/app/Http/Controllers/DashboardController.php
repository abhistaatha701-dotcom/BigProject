<?php

namespace App\Http\Controllers;

use App\Models\Kamar;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKamar = Kamar::count();

        $kamarTerisi = Kamar::where('status', 'Terisi')->count();

        $kamarTersedia = Kamar::where('status', 'Tersedia')->count();

        return view('dashboard', compact(
            'jumlahKamar',
            'kamarTerisi',
            'kamarTersedia'
        ));
    }
}