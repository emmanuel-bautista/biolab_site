<?php

use App\Http\Controllers\LabTestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/estudio/{slug}', [LabTestController::class, 'show'])->name('lab-test.show');
