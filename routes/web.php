<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;



Route::get('/', [BerandaController::class, 'beranda']);
Route::get('/home', [HomeController::class, 'home']);
Route::get('/profil', [ProfilController::class, 'profil']);
Route::get('/kontak', [KontakController::class, 'kontak']);
Route::get('/student', [StudentController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'guardian']);
Route::get('/classroom', [ClassroomController::class, 'classroom']);
Route::get('/teacher', [TeacherController::class, 'teacher']);
Route::get('/subject', [SubjectController::class, 'subject']);

