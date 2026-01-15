<?php

use Illuminate\Support\Facades\Route;

// Redirect halaman utama ke lab
Route::get('/', function () {
    return redirect()->route('lab.index');
});

// Rute utama lab
Route::get('/lab', function () {
    return view('lab.index');
})->name('lab.index');