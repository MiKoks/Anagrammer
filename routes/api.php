<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnagramController;
use App\Http\Controllers\Api\WordbaseController;

Route::get('/anagrams', AnagramController::class);
Route::post('/wordbase/import', WordbaseController::class);
