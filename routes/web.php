<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\StudentLinkController;

Route::get('/', function () {
    // ✅ Par défaut -> login
    // si tu veux que connecté -> dashboard, utilise la version "smart" ci-dessous
    return redirect()->route('login');
});

/*
// ✅ Version "smart" (optionnelle) : connecté -> dashboard sinon -> login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/my-notes', [NoteController::class, 'myNotes'])->name('notes.my');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('students', StudentController::class);
});
Route::get('/admin/link-student', [StudentLinkController::class, 'create'])->name('admin.link-student.create');
Route::post('/admin/link-student', [StudentLinkController::class, 'store'])->name('admin.link-student.store');

require __DIR__.'/auth.php';
