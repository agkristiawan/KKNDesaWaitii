<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
})->name("home");

Route::get('/dataset', function () {
    return view('dataset');
})->name("dataset");

Route::get('/proker', function () {
    return view('proker');
})->name("proker");

Route::prefix("proker")->group(function() {
    Route::get('/mangrove', function () {
        return view('mangrove');
    });

    Route::get('/arabiman', function () {
        return view('arabiman');
    });
});

Route::resource('dataair', AirController::class);