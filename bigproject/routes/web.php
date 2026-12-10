
<?php

use Illuminate\Support\Facades\Route;

use App\Models\Kamar;

use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PembayaranController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', function () {

    return view('dashboard', [
        'jumlahKamar' => Kamar::count(),

        'kamarTerisi' => Kamar::where(
            'status', 'Terisi'
        )->count(),

        'kamarTersedia' => Kamar::where(
            'status', 'Tersedia'
        )->count(),
    ]);

})->name('dashboard');

// CRUD Data Kamar
Route::resource('kamar', KamarController::class);

// CRUD Data Penghuni
Route::resource('penghuni', PenghuniController::class);

// CRUD Data Penyewaan
Route::resource('penyewaan', PenyewaanController::class);

// CRUD Data Pembayaran
Route::resource('pembayaran', PembayaranController::class);
