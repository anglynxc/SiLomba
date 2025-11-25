<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CompetitionController as AdminCompetitionController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Mitra\DashboardController as MitraDashboardController;
use App\Http\Controllers\Mitra\CompetitionController as MitraCompetitionController;
use App\Http\Controllers\Mitra\RegistrationController as MitraRegistrationController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\MitraRequestController as UserMitraRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/lomba', [CompetitionController::class, 'index'])->name('competitions.index');
    Route::get('/lomba/{slug}', [CompetitionController::class, 'show'])->name('competitions.show');

    Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/upgrade-mitra', [AdminUserController::class, 'upgradeToMitra'])->name('users.upgrade-mitra');
    Route::post('/users/{id}/downgrade-user', [AdminUserController::class, 'downgradeToUser'])->name('users.downgrade-user');
    Route::post('/users/{id}/make-admin', [AdminUserController::class, 'makeAdmin'])->name('users.make-admin');
    Route::post('/users/{id}/remove-admin', [AdminUserController::class, 'removeAdmin'])->name('users.remove-admin');
    
    Route::get('/competitions', [AdminCompetitionController::class, 'index'])->name('competitions.index');
    Route::get('/competitions/{id}', [AdminCompetitionController::class, 'show'])->name('competitions.show');
    Route::post('/competitions/{id}/approve', [AdminCompetitionController::class, 'approve'])->name('competitions.approve');
    Route::post('/competitions/{id}/reject', [AdminCompetitionController::class, 'reject'])->name('competitions.reject');
    Route::post('/competitions/{id}/update-status', [AdminCompetitionController::class, 'updateStatus'])
        ->name('competitions.update-status');
    Route::delete('/competitions/{id}', [AdminCompetitionController::class, 'destroy'])->name('competitions.destroy');
    
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
});

    Route::prefix('mitra')->name('mitra.')->middleware(['auth', 'mitra'])->group(function () {
    Route::get('/dashboard', [MitraDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/competitions', [MitraCompetitionController::class, 'index'])->name('competitions.index');
    Route::get('/competitions/create', [MitraCompetitionController::class, 'create'])->name('competitions.create');
    Route::post('/competitions', [MitraCompetitionController::class, 'store'])->name('competitions.store');
    Route::get('/competitions/{id}/edit', [MitraCompetitionController::class, 'edit'])->name('competitions.edit');
    Route::put('/competitions/{id}', [MitraCompetitionController::class, 'update'])->name('competitions.update');
    Route::delete('/competitions/{id}', [MitraCompetitionController::class, 'destroy'])->name('competitions.destroy');
    
    Route::delete('/account', [MitraDashboardController::class, 'destroyAccount'])->name('account.destroy');
    
    Route::get('/registrations', [MitraRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/competition/{competitionId}', [MitraRegistrationController::class, 'index'])->name('registrations.by-competition');
    Route::get('/registrations/{id}', [MitraRegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/registrations/{id}/approve', [MitraRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{id}/reject', [MitraRegistrationController::class, 'reject'])->name('registrations.reject');
});

    Route::prefix('user')->name('user.')->middleware(middleware: ['auth', 'user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::post('/profile/avatar', [UserProfileController::class, 'uploadAvatar'])->name('profile.upload-avatar');
    Route::delete('/profile/avatar', [UserProfileController::class, 'removeAvatar'])->name('profile.remove-avatar');
    
    Route::delete('/account', [UserProfileController::class, 'destroyAccount'])->name('account.destroy');
    
    Route::get('/mitra-request', [UserMitraRequestController::class, 'create'])->name('mitra-request.create');
    Route::post('/mitra-request', [UserMitraRequestController::class, 'store'])->name('mitra-request.store');
    Route::get('/mitra-request/status', [UserMitraRequestController::class, 'show'])->name('mitra-request.show');
    
    Route::get('/competitions', [UserDashboardController::class, 'competitions'])->name('competitions.index');
    
    Route::get('/registrations', function () {
        return view('user.registrations.index');
    })->name('registrations.index');
});

    Route::middleware(['auth', 'user'])->group(function () {
    Route::post('/lomba/{competitionId}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

    Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});