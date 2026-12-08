<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DocumentRequestController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/health', fn () => response()->json(['status' => 'ok']));

// Laboratory 10 — liveness never touches the database.
Route::get('/health/live', fn () => response()->json(['status' => 'live'], 200));

// Laboratory 10 — readiness proves the database answers a cheap query.
Route::get('/health/ready', function () {
    try {
        DB::select('SELECT 1');

        return response()->json(['status' => 'ready'], 200);
    } catch (\Throwable $e) {
        // Generic status only: never leak exception details or credentials.
        return response()->json(['status' => 'unavailable'], 503);
    }
});

// Guest Routes (Only unauthenticated users can access)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes (Only logged-in users can access)
// GET = read, POST = create, PATCH = change status
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DocumentRequestController::class, 'index'])->name('dashboard');
    Route::get('/document-requests/{documentRequest}', [DocumentRequestController::class, 'show'])->name('document-requests.show');
    Route::post('/document-requests', [DocumentRequestController::class, 'store'])->name('document-requests.store');
    Route::patch('/document-requests/{documentRequest}', [DocumentRequestController::class, 'updateStatus'])->name('document-requests.update-status');
    Route::delete('/document-requests/{documentRequest}', [DocumentRequestController::class, 'destroy'])->name('document-requests.destroy');
});

