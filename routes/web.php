<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\MatakuliahController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (!session()->has('login')) {
        return redirect('/login');
    }

    return view('dashboard.index');

});

/*
|--------------------------------------------------------------------------
| CRUD TUGAS
|--------------------------------------------------------------------------
*/

Route::resource('tugas', TugasController::class);

/*
|--------------------------------------------------------------------------
| CRUD MATA KULIAH
|--------------------------------------------------------------------------
*/

Route::resource('matakuliah', MatakuliahController::class);

/*
|--------------------------------------------------------------------------
| DEADLINE
|--------------------------------------------------------------------------
*/

Route::get('/deadline', function () {

    if (!session()->has('login')) {
        return redirect('/login');
    }

    return view('deadline.index');

});

/*
|--------------------------------------------------------------------------
| PROFIL
|--------------------------------------------------------------------------
*/

Route::get('/profil', function () {

    if (!session()->has('login')) {
        return redirect('/login');
    }

    return view('profil.index');

});