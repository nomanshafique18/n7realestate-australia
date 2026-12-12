<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PageSectionController as AdminPageSectionController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SectionContentController as AdminSectionContentController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter', [HomeController::class, 'subscribe'])->name('newsletter.subscribe');

Route::redirect('/login', '/admin/login')->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 4.1 Pages CRUD
        Route::resource('pages', AdminPageController::class)->except(['show']);

        // 4.2 Standalone Page Sections CRUD
        Route::resource('sections', AdminPageSectionController::class)->except(['show']);

        // 4.2 Page-Scoped Sections CRUD + Reorder
        Route::prefix('pages/{page}/sections')->name('pages.sections.')->group(function () {
            Route::get('/', [AdminPageSectionController::class, 'index'])->name('index');
            Route::get('/create', [AdminPageSectionController::class, 'create'])->name('create');
            Route::post('/', [AdminPageSectionController::class, 'store'])->name('store');
            Route::get('/{section}/edit', [AdminPageSectionController::class, 'edit'])->name('edit');
            Route::put('/{section}', [AdminPageSectionController::class, 'update'])->name('update');
            Route::delete('/{section}', [AdminPageSectionController::class, 'destroy'])->name('destroy');
            Route::post('/reorder', [AdminPageSectionController::class, 'reorder'])->name('reorder');

            // 5. Page-Scoped Section Content & Services
            Route::resource('{section}/content', AdminSectionContentController::class)
                ->except(['show'])
                ->parameters(['content' => 'content']);

            Route::resource('{section}/services', AdminServiceController::class)
                ->except(['show'])
                ->parameters(['services' => 'service']);
        });

        // 5. Standalone Section Content & Services
        Route::resource('sections.content', AdminSectionContentController::class)
            ->except(['show'])
            ->parameters(['sections' => 'section', 'content' => 'content']);

        Route::resource('sections.services', AdminServiceController::class)
            ->except(['show'])
            ->parameters(['sections' => 'section', 'services' => 'service']);

        // 5. Standalone Services CRUD
        Route::resource('services', AdminServiceController::class)->except(['show']);

        // Users (Newsletter & Contact Records)
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/read', [AdminUserController::class, 'markRead'])->name('users.mark-read');
        Route::post('/users/{user}/reply', [AdminUserController::class, 'reply'])->name('users.reply');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Global Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Admin Profile
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

        // Global Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Admin Profile
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });
});
