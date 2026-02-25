<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrizerController;
use App\Http\Controllers\TipUslugeController;
use App\Http\Controllers\TipKlijentaController;
use App\Http\Controllers\DuzinaKoseController;
use App\Http\Controllers\CenovnikController;
use App\Http\Controllers\KategorijaFrizerController;
use App\Http\Controllers\KlijentController;
use App\Http\Controllers\TerminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('tip_klijenta', TipKlijentaController::class);
    Route::resource('frizer', FrizerController::class);
    Route::resource('kategorija_frizer', KategorijaFrizerController::class);
    Route::resource('tip_usluge', TipUslugeController::class);
    Route::resource('duzina_kose', DuzinaKoseController::class);
    Route::resource('cenovnik', CenovnikController::class);
    Route::resource('klijent', KlijentController::class);
    Route::resource('termin', TerminController::class);

    Route::get('/dashboard/diagram', [DashboardController::class, 'getZaradaPoMesecima'])->name('dashboard.diagram');


    Route::get('cenovnik/data', [CenovnikController::class, 'getCenovnikData'])->name('cenovnik.data');

});
