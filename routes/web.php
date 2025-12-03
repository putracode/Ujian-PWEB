<?php

use App\Models\Masyarakat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\MasyarakatController;

// Route::get('/', function () {
//     return view('back.index',['masyarakat' => Masyarakat::all()]);
// });

Route::resource('/back/masyarakat', MasyarakatController::class);
Route::resource('/back/petugas', PetugasController::class);