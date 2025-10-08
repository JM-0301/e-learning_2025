<?php

use App\Http\Controllers\Admin\ProgramStudyController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('courses', CourseController::class);
    Route::get('courses/{course}/materials/create', [MaterialController::class, 'create'])
        ->name('courses.materials.create');
    Route::post('courses/{course}/materials', [MaterialController::class, 'store'])
        ->name('courses.materials.store');
    Route::delete('courses/{course}/materials/{material}', [MaterialController::class, 'destroy'])
        ->name('courses.materials.destroy');

    Route::middleware('role:super-admin|admin-prodi')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('program-studies', ProgramStudyController::class);
    });
});

require __DIR__.'/auth.php';
