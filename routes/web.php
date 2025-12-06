<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CompetitionController as AdminCompetitionController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Mitra\DashboardController as MitraDashboardController;
use App\Http\Controllers\Mitra\CompetitionController as MitraCompetitionController;
use App\Http\Controllers\Mitra\RegistrationController as MitraRegistrationController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\UserProfileController as UserProfileController; 
use App\Http\Controllers\User\UserCompetitionController;
use App\Http\Controllers\User\UserRegistrationController;
use App\Http\Controllers\User\MitraRequestController as UserMitraRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;


Route::get('/', [HomeController::class, 'index'])->name('home');

// === PUBLIC COMPETITION ROUTES === (UNTUK SEMUA ORANG)
Route::get('/lomba', [CompetitionController::class, 'index'])->name('public.competitions.index');
// HAPUS ALIAS INI: JANGAN PAKAI competitions.index (KONFLIK DENGAN USER)

Route::get('/lomba/{slug}', [CompetitionController::class, 'show'])->name('public.competitions.show');
// HAPUS ALIAS INI: JANGAN PAKAI competitions.show (KONFLIK DENGAN USER)

Route::get('/lomba/kategori/{categorySlug}', [CompetitionController::class, 'byCategory'])
    ->name('public.competitions.byCategory');


Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// === USER ROUTES === (UNTUK USER YANG SUDAH LOGIN)
Route::prefix('user')->name('user.')->middleware(['auth', 'user'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Competitions - UNTUK USER LOGIN
    Route::get('/competitions', [UserCompetitionController::class, 'index'])->name('competitions.index');    
    Route::get('/competitions/{id}', [UserCompetitionController::class, 'show'])->name('competitions.show');
    
    // Registrations
    Route::get('/registrations', [UserRegistrationController::class, 'index'])->name('registrations.index');
    
    // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [UserProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [UserProfileController::class, 'update'])->name('update');
        Route::post('/avatar', [UserProfileController::class, 'uploadAvatar'])->name('upload-avatar');
        Route::delete('/avatar', [UserProfileController::class, 'removeAvatar'])->name('remove-avatar');
    });
    
    // Account Management (Delete Account)
    Route::delete('/account', [UserProfileController::class, 'destroyAccount'])->name('account.destroy');
    
    // Mitra Request Routes
    Route::get('/mitra-request', [UserMitraRequestController::class, 'create'])->name('mitra-request.create');
    Route::post('/mitra-request', [UserMitraRequestController::class, 'store'])->name('mitra-request.store');
    Route::get('/mitra-request/status', [UserMitraRequestController::class, 'show'])->name('mitra-request.show');
});


// === REGISTRATION ROUTES === (UNTUK USER DAFTAR KOMPETISI)
Route::middleware(['auth', 'user'])->group(function () {
    Route::post('/lomba/{competitionId}/daftar', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});


// === ADMIN ROUTES ===
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('users')->name('users.')->group(function () {
        // CRUD Users
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/create', [AdminUserController::class, 'create'])->name('create');
        Route::post('/', [AdminUserController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminUserController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminUserController::class, 'destroy'])->name('destroy');
        
        // User Role Management (from users index page)
        Route::post('/{id}/upgrade-mitra', [AdminUserController::class, 'upgradeToMitra'])->name('upgrade-mitra');
        Route::post('/{id}/downgrade-user', [AdminUserController::class, 'downgradeToUser'])->name('downgrade-user');
        Route::post('/{id}/make-admin', [AdminUserController::class, 'makeAdmin'])->name('make-admin');
        Route::post('/{id}/remove-admin', [AdminUserController::class, 'removeAdmin'])->name('remove-admin');
    });
   
    Route::prefix('mitra-requests')->name('mitra-requests.')->group(function () {
        Route::get('/pending', [AdminUserController::class, 'pendingMitraRequests'])->name('pending');
        Route::post('/{id}/approve', [AdminUserController::class, 'approveMitraRequest'])->name('approve');
        Route::post('/{id}/reject', [AdminUserController::class, 'rejectMitraRequest'])->name('reject');
    });
    
   Route::prefix('competitions')->name('competitions.')->group(function () {
    Route::get('/', [AdminCompetitionController::class, 'index'])->name('index');
    Route::get('/{id}', [AdminCompetitionController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [AdminCompetitionController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [AdminCompetitionController::class, 'reject'])->name('reject');
    Route::post('/{id}/update-status', [AdminCompetitionController::class, 'updateStatus'])
        ->name('update-status');
    Route::delete('/{id}', [AdminCompetitionController::class, 'destroy'])->name('destroy');
    
    // ===== ROUTES UNTUK VERTICAL POSTER & HOME SLIDER =====
    // GUNAKAN CompetitionImageController untuk image upload
    
    // 1. Upload vertical poster (600x800px)
    Route::post('/{competition}/upload-vertical-poster', 
        [App\Http\Controllers\Admin\CompetitionImageController::class, 'uploadVerticalPoster'])
        ->name('upload-vertical-poster');
    
    // 2. Upload multiple images untuk homepage slider
    Route::post('/{competition}/upload-slider-images', 
        [App\Http\Controllers\Admin\CompetitionImageController::class, 'uploadSliderImages'])
        ->name('upload-slider-images');
    
    // 3. Remove single image dari slider
    Route::delete('/{competition}/remove-slider-image', 
        [App\Http\Controllers\Admin\CompetitionImageController::class, 'removeSliderImage'])
        ->name('remove-slider-image');
});
    
    
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        
        // Optional: Toggle status
        Route::post('/{id}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])
            ->name('toggle-status');
    });
});


// === MITRA ROUTES ===
Route::prefix('mitra')->name('mitra.')->middleware(['auth', 'mitra'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [MitraDashboardController::class, 'index'])->name('dashboard');
    
    // Account Management
    Route::delete('/account', [MitraDashboardController::class, 'destroyAccount'])->name('account.destroy');
    
    Route::prefix('competitions')->name('competitions.')->group(function () {
        Route::get('/', [MitraCompetitionController::class, 'index'])->name('index');
        Route::get('/create', [MitraCompetitionController::class, 'create'])->name('create');
        Route::post('/', [MitraCompetitionController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [MitraCompetitionController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MitraCompetitionController::class, 'update'])->name('update');
        Route::delete('/{id}', [MitraCompetitionController::class, 'destroy'])->name('destroy');
    });
    
    Route::prefix('registrations')->name('registrations.')->group(function () {
        Route::get('/', [MitraRegistrationController::class, 'index'])->name('index');
        Route::get('/competition/{competitionId}', [MitraRegistrationController::class, 'index'])
            ->name('by-competition');
        Route::get('/{id}', [MitraRegistrationController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [MitraRegistrationController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [MitraRegistrationController::class, 'reject'])->name('reject');
    });
});

// Debug route
Route::get('/check-competition-columns', function() {
    if (app()->environment('local')) {
        $columns = Schema::getColumnListing('competitions');
        return [
            'columns' => $columns,
            'sample_competition' => \App\Models\Competition::first()
        ];
    }
    abort(404);
});

// Route untuk debug
Route::get('/debug-routes', function() {
    if (app()->environment('local')) {
        return [
            'competitions.index exists' => Route::has('competitions.index'),
            'public.competitions.index exists' => Route::has('public.competitions.index'),
            'user.competitions.index exists' => Route::has('user.competitions.index'),
            'all_competitions_routes' => collect(Route::getRoutes()->getRoutesByName())
                ->filter(fn($route, $name) => str_contains($name, 'competitions'))
                ->keys()
                ->toArray()
        ];
    }
    abort(404);
});