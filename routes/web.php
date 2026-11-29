<?php

 use App\Http\Controllers\ChirpController;
 use Illuminate\Support\Facades\Route;

 Route::get('/chirps', [ChirpController::class, 'index'])->name('chirps.index');
 Route::post('/chirps', [ChirpController::class, 'store'])->name('chirps.store');
 /*Route::get('/chirps', function () {
     $chirps = [
        ['message' => 'First chirp!'],
        ['message' => 'Hello Laravel!']
     ];
     
     return view('chirps.index', ['chirps' => $chirps]);
 });
 */