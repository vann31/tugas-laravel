<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PlushController;


Route::get('/', function () {
    return view('login');
});

Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost']);
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost']);

});


Route::group(['middleware' => 'auth'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/edit/{id}', [HomeController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [HomeController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [HomeController::class, 'destroy'])->name('destroy');
});

Route::get('/store', function () {
    return view('store');
})->name('store');

Route::get('/manga', [MangaController::class, 'index'])->name('manga');
Route::post('/manga/buy', [MangaController::class, 'buy'])->name('manga.buy');
Route::resource('transactions', TransactionController::class);
Route::get('/plush', [PlushController::class, 'index'])->name('plush');
Route::post('/plus/buy', [PlushController::class, 'buy'])->name('plush.buy');