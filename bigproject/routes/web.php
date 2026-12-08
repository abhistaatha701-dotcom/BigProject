<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenyewaanController;
use App\Models\Kamar;
use App\Http\Controllers\PenghuniController;

Route::get('/', function () {
    return view('welcome');

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {

    return view('dashboard', [
        'jumlahKamar' => Kamar::count(),
        'kamarTerisi' => Kamar::where('status', 'Terisi')->count(),
        'kamarTersedia' => Kamar::where('status', 'Tersedia')->count(),
    ]);
        })->name('dashboard');
});
Route::resource('penyewaan', PenyewaanController::class);
Route::resource('penghuni', PenghuniController::class)->except(['show']);