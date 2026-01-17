<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Display/Index');
})->name('home');

// Public Display Route (No Auth Required)
Route::get('/display', function () {
    return Inertia::render('Display/Index');
})->name('display');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/program-studis', function () {
        return Inertia::render('ProgramStudi/Index');
    })->name('program-studis.index')->middleware('permission:view_prodi');

    Route::get('/dosens', function () {
        return Inertia::render('Dosen/Index');
    })->name('dosens.index')->middleware('permission:view_dosen');

    Route::get('/ruangans', function () {
        return Inertia::render('Ruangan/Index');
    })->name('ruangans.index')->middleware('permission:view_ruangan');

    Route::get('/matakuliahs', function () {
        return Inertia::render('Matakuliah/Index');
    })->name('matakuliahs.index')->middleware('permission:view_matakuliah');

    Route::get('/jadwals', function () {
        return Inertia::render('Jadwal/Index');
    })->name('jadwals.index')->middleware('permission:view_jadwal');

    Route::get('/announcements', function () {
        return Inertia::render('Announcement/Index');
    })->name('announcements.index')->middleware('permission:view_pengumuman');

    Route::get('/users', function () {
        return Inertia::render('User/Index');
    })->name('users.index')->middleware('permission:view_users');

    Route::get('/roles', function () {
        return Inertia::render('Role/Index');
    })->name('roles.index')->middleware('permission:view_roles');

    Route::get('/permissions', function () {
        return Inertia::render('Permission/Index');
    })->name('permissions.index')->middleware('permission:view_roles'); // Grouped with roles for now

    Route::get('/settings', function () {
        return Inertia::render('Setting/Index');
    })->name('settings.index')->middleware('role:admin'); // Only admin permissions, or create a 'manage_settings' permission? Seeder didn't have manage_settings, maybe stick to admin role or add a permission later. Let's use role:admin for safety.
});

require __DIR__.'/auth.php';
