<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TerminController;

Route::get('/usluge', [TerminController::class, 'getAllUsluge']);
Route::get('/termin/usluge/{termin_id}', [TerminController::class, 'getUsluge']);
Route::post('/termin-usluga/attach/{termin_id}', [TerminController::class, 'attachUsluga']);
Route::delete('/termin-usluga/detach/{termin_id}', [TerminController::class, 'detachUsluga']);

