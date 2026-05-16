<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::resource('pegawai', PegawaiController::class)
    ->except(['create', 'show', 'edit']);

Route::get('/', function () {
    return redirect('/pegawai');
});
