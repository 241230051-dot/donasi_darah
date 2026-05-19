<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorController;

Route::get('/', function () {
    return redirect()->route('donors.index');
});

Route::resource('donors', DonorController::class);
