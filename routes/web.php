<?php

use App\Http\Controllers\Admin\RegisteredUserController as AdminRegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentReminderController;
use App\Models\User;
use App\Http\Controllers\DocumentLogController;
use App\Http\Controllers\Admin\DashboardController;

// Kirim reminder dokumen
Route::get('/kirim-reminder-dokumen', [DocumentReminderController::class, 'kirimReminder']);
Route::put('/documents/{id}/status', [DocumentController::class, 'updateStatus'])->name('documents.updateStatus');


// Halaman utama
Route::get('/', function () {
    return view('auth.login');
});

// Redirect dashboard sesuai role user
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'user'  => redirect()->route('user.dashboard'),
            default => abort(403, 'Unauthorized'),
        };
    })->name('dashboard');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'can:isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard admin
    // Route::get('/dashboard', function () {
    //     $totalUsers = User::count();
    //     $totalAdmins = User::where('role', 'admin')->count();
    //     $totalRegularUsers = User::where('role', 'user')->count();
    //     $users = User::all();

    //     return view('admin.dashboard', compact(
    //         'totalUsers', 
    //         'totalAdmins', 
    //         'totalRegularUsers',
    //         'users'
    //     ));
    // })->name('dashboard');
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    // Manajemen user
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    // Route::put('/dokumen/{id}/status', [DocumentController::class, 'updateStatus'])->name('documents.updateStatus');
    Route::get('/admin/daftar-pengguna', [UserController::class, 'index'])->name('admin.users.index');


});

// ==================== USER ROUTES ====================
// Route::middleware(['auth', 'can:isUser'])->group(function () {
//     Route::get('/view', function () {
//         return view('dashboard-user');
//     })->name('user.dashboard');
// });
Route::middleware(['auth', 'verified'])->group(function () {
    // Route::get('/admin/dashboard', function () {
    //     return view('admin.dashboard');
    // })->middleware('can:isAdmin')->name('admin.dashboard');

Route::get('/user/dashboard', [DocumentController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:isUser'])
    ->name('user.dashboard');

}); 



// ==================== DOKUMEN ====================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('documents', DocumentController::class);
});

// ==================== LOGOUT ====================
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');



Route::post('/document-logs', [DocumentLogController::class, 'logEvent']);
Route::get('/document-logs/{document_id}', [DocumentLogController::class, 'getLogsByDocument']);


// Dokumen (admin)
Route::get('admin/daftar-dokumen', [DocumentController::class, 'adminIndex'])->name('admin.documents.index');

// Log Dokumen (admin)
Route::get('admin/daftar-log', [DocumentLogController::class, 'index'])->name('admin.document-logs.index');


Route::get('/admin/log', [DocumentLogController::class, 'index'])->name('admin.log');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Route::middleware(['auth', 'verified', 'can:isUser'])->group(function () {
//     Route::get('/dokumen-saya', [DocumentController::class, 'userDocuments'])->name('user.documents');
// });

// Route::middleware(['auth', 'verified', 'can:isUser'])->group(function () {
//     Route::get('/documents-task', [DocumentController::class, 'tasks'])->name('documents.tasks');
// });

Route::middleware(['auth', 'verified', 'can:isUser'])->group(function () {
    Route::get('/dokumen-saya', [DocumentController::class, 'userDocuments'])
        ->name('user.documents');

    // Route untuk melihat detail / download dokumen
    Route::get('/dokumen-saya/{document}', [DocumentController::class, 'show'])
        ->name('user.documents.show');

    // Route untuk update file dokumen saja
    Route::put('/dokumen-saya/{document}/update-file', [DocumentController::class, 'updateFile'])
        ->name('user.documents.update');

    // Route untuk halaman tasks (opsional)
    Route::get('/documents-task', [DocumentController::class, 'tasks'])
        ->name('documents.tasks');
});

