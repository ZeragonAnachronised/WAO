<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

Route::get('/', function () {
    $user = Auth::user();
    return view('home', ['user' => $user]);
})->name('home');

Route::get('users', [MainController::class, 'getUser']);
Route::get('/user/{id}', [MainController::class, 'getUser']);
Route::get('/registration', function () {
    return view('registration', ['errors' => []]);
});
Route::get('/login', function () {
    return view('login', ['err' => false]);
});
Route::post('/register', [MainController::class, 'register']);
Route::post('/log', [MainController::class, 'login']);
Route::get('/logout', [MainController::class, 'logout']);