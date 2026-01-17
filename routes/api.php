<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProgramStudiController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\RuanganController;
use App\Http\Controllers\Api\MatakuliahController;
use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\AcademicYearController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('dashboard/stats', [DashboardController::class, 'stats']);

    Route::apiResource('program-studis', ProgramStudiController::class)->names('api.program-studis');
    Route::get('dosens/template', [DosenController::class, 'template']);
    Route::post('dosens/preview', [DosenController::class, 'preview']);
    Route::post('dosens/import', [DosenController::class, 'import']);
    Route::apiResource('dosens', DosenController::class)->names('api.dosens');
    Route::apiResource('ruangans', RuanganController::class)->names('api.ruangans');
    Route::get('matakuliahs/template', [MatakuliahController::class, 'template']);
    Route::post('matakuliahs/preview', [MatakuliahController::class, 'preview']);
    Route::post('matakuliahs/import', [MatakuliahController::class, 'import']);
    Route::apiResource('matakuliahs', MatakuliahController::class)->names('api.matakuliahs');
    Route::apiResource('jadwals', JadwalController::class)->names('api.jadwals');
    Route::post('jadwals/{jadwal}/cancel', [JadwalController::class, 'cancel'])->name('api.jadwals.cancel');
    Route::post('jadwals/{jadwal}/reschedule', [JadwalController::class, 'reschedule'])->name('api.jadwals.reschedule');
    Route::apiResource('academic-years', AcademicYearController::class)->names('api.academic-years');
    Route::apiResource('announcements', AnnouncementController::class)->names('api.announcements');
    
    // Settings (Public Read? Or Auth Read?) - Let's verify requirement. 
    // Usually settings like logo are public read for display page.
    // The previous code had Controller protection for update/uploadLogo only.
    // Display Page uses /api/settings to get logo. Display Page is PUBLIC.
    // So Settings Index MUST be outside auth if used by public display.
    
    // Let's Keep Settings Index OUTSIDE auth if possibly public, OR make a public endpoint.
    // The Display Page calls `axios.get('/api/settings')`. Public Display has no auth.
    // So `Route::get('settings', ...)` must be PUBLIC.
    // `update` and `uploadLogo` must be AUTH.
    
    Route::post('settings', [SettingController::class, 'update']);
    Route::post('settings/logo', [SettingController::class, 'uploadLogo']);

    Route::apiResource('users', UserController::class)->names('api.users');
    Route::apiResource('roles', RoleController::class)->names('api.roles');
    Route::get('permissions', [RoleController::class, 'permissions'])->name('api.permissions');
    Route::post('permissions', [RoleController::class, 'storePermission'])->name('api.permissions.store');
});

// Public Routes
Route::get('settings', [SettingController::class, 'index']); // Public for Display Page

