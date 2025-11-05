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
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\AdminGuardianController;



Route::get('/', [BerandaController::class, 'beranda']);
Route::get('/home', [HomeController::class, 'home']);
Route::get('/profil', [ProfilController::class, 'profil']);
Route::get('/kontak', [KontakController::class, 'kontak']);
Route::get('/student', [StudentController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'guardian']);
Route::get('/classroom', [ClassroomController::class, 'classroom']);
Route::get('/teacher', [TeacherController::class, 'teacher']);
Route::get('/subject', [SubjectController::class, 'subject']);
Route::get('/dashboard', function () {
    return view('admin.dashboard');
}); 


// ===== ROUTE UNTUK ADMIN PANEL =====
Route::prefix('admin')->name('admin.')->group(function () {



    // Student admin
    Route::get('/student', [AdminStudentController::class, 'index'])->name('student.index');
    Route::post('/student', [AdminStudentController::class, 'store'])->name('student.store');

    // Teacher admin
    Route::get('/teacher', [AdminTeacherController::class, 'index'])->name('teacher.index');
    Route::post('/teacher', [AdminTeacherController::class, 'store'])->name('teacher.store');
    Route::get('/teacher/component', [AdminTeacherController::class, 'adminIndex'])->name('teacher.component');

    // Guardian admin
    Route::get('/guardian', [AdminGuardianController::class, 'index'])->name('guardian.index');
    Route::post('/guardian', [AdminGuardianController::class, 'store'])->name('guardian.store');

    // Subject admin
    Route::get('/subject', [SubjectController::class, 'adminIndex'])->name('subject.index');

    // Classroom admin
    Route::get('/classroom', [ClassroomController::class, 'adminIndex'])->name('classroom.index');

});