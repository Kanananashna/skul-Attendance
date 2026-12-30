<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SchoolClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect authenticated users to their respective dashboards.
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdministrator()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isTeacher()) {
        return redirect()->route('teacher.dashboard');
    }

    abort(403, 'Your account does not have an assigned role.');

})->middleware(['auth'])->name('dashboard');


// Administrator routes.
Route::middleware(['auth', 'role:administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Class management.
        Route::get('/classes/{class}/students', [
            SchoolClassController::class,
            'students'
        ])->name('classes.students');

        Route::resource('classes', SchoolClassController::class)
            ->except(['show']);

        // User management.
        Route::patch('/users/{user}/toggle-status', [
            UserController::class,
            'toggleStatus'
        ])->name('users.toggle-status');

        Route::resource('users', UserController::class)
            ->except(['show']);

        // Student management.
        Route::resource('students', StudentController::class)
            ->except(['show']);
    });


// Teacher routes.
Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])
            ->name('dashboard');
    });


// Shared authenticated user routes.
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__.'/auth.php';
