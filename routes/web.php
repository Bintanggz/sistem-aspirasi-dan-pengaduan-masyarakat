<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\ReportController as MasyarakatReportController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\ReportController as PetugasReportController;
use App\Http\Controllers\Kepala\DashboardController as KepalaDashboardController;
use App\Http\Controllers\ResponseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home Page (Public)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Public Pages
Route::get('/tentang', function () {
    return view('pages.tentang');
})->name('tentang');

Route::get('/panduan', function () {
    return view('pages.panduan');
})->name('panduan');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

// Authentication Routes (Public)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route (Authenticated)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ==================== MASYARAKAT ROUTES ====================
Route::middleware(['auth', 'role:Masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [MasyarakatDashboardController::class, 'index'])->name('dashboard');
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/create', [MasyarakatReportController::class, 'create'])->name('create');
        Route::post('/', [MasyarakatReportController::class, 'store'])->name('store');
        Route::get('/{id}', [MasyarakatReportController::class, 'show'])->name('show');
    });
});

// ==================== ADMIN DISKOMINFO ROUTES ====================
Route::middleware(['auth', 'role:Admin Diskominfo'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Reports Management
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::get('/{id}', [AdminReportController::class, 'show'])->name('show');
        Route::post('/{id}/verify', [AdminReportController::class, 'verify'])->name('verify');
        Route::post('/{id}/assign', [AdminReportController::class, 'assign'])->name('assign');
        Route::post('/{id}/update-status', [AdminReportController::class, 'updateStatus'])->name('update-status');
        Route::post('/{id}/respond', [AdminReportController::class, 'respond'])->name('respond');
        Route::get('/export/pdf', [AdminReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [AdminReportController::class, 'exportExcel'])->name('export.excel');
    });
    
    // Categories Management
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminCategoryController::class, 'destroy'])->name('destroy');
    });
});

// ==================== PETUGAS ROUTES ====================
Route::middleware(['auth', 'role:Petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    
    // Reports Management
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [PetugasReportController::class, 'index'])->name('index');
        Route::get('/{id}', [PetugasReportController::class, 'show'])->name('show');
        Route::post('/{id}/update-progress', [PetugasReportController::class, 'updateProgress'])->name('update-progress');
        Route::post('/{id}/upload-proof', [PetugasReportController::class, 'uploadProof'])->name('upload-proof');
        Route::post('/{id}/complete', [PetugasReportController::class, 'complete'])->name('complete');
        Route::post('/{id}/respond', [PetugasReportController::class, 'respond'])->name('respond');
    });
});

// ==================== KEPALA ROUTES ====================
Route::middleware(['auth', 'role:Kepala'])->prefix('kepala')->name('kepala.')->group(function () {
    // Dashboard (Read-only)
    Route::get('/dashboard', [KepalaDashboardController::class, 'index'])->name('dashboard');
});

// ==================== SHARED ROUTES ====================
Route::middleware('auth')->group(function () {
    // Responses (can be accessed by Admin and Petugas)
    Route::post('/reports/{reportId}/responses', [ResponseController::class, 'store'])->name('responses.store');
    Route::delete('/responses/{id}', [ResponseController::class, 'destroy'])->name('responses.destroy');
});
