<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\DocenteController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class,'index'])->name('home');

Route::resource('carreras', CarreraController::class);
Route::resource('materias', MateriaController::class);
Route::resource('estudiantes', EstudianteController::class);
Route::resource('docentes', DocenteController::class);
