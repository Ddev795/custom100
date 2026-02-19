<?php

use App\Http\Controllers\pages\Page2;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\authentications\RegisterBasic;


Route::get('/run-migrate-seed', function () {

    Artisan::call('migrate', [
        '--force' => true
    ]);

    Artisan::call('db:seed', [
        '--force' => true
    ]);

    return response()->json([
        'message' => 'Migration and Seeding completed successfully'
    ]);
});

Route::get('/make-storage-link', function() {
    try {
        Artisan::call('storage:link');
        return "✅ Storage link created successfully!";
    } catch (\Exception $e) {
        return "❌ Error: " . $e->getMessage();
    }
});


Route::get('/clear-all', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('optimize:clear');

    return "All caches cleared successfully!";
});


// Main Page Route
Route::get('/', [HomePage::class, 'index'])->name('home');
Route::get('/location', [HomePage::class, 'location'])->name('location');
Route::get('/privacy-policy', [HomePage::class, 'privacy'])->name('privacy');
Route::get('/terms-and-condtion', [HomePage::class, 'terms'])->name('terms');



Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');


Route::get('/admin', [AuthController::class, 'login'])->name('login');
Route::post('/admin/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dasboard');
Route::get('/admin/dashboard/slider', [DashboardController::class, 'slider'])->name('setting.slider');
Route::get('/admin/dashboard/location', [DashboardController::class, 'location'])->name('location.location');
Route::get('/admin/dashboard/basicsetup', [DashboardController::class, 'basicSetup'])->name('setting.basic');
Route::post('/admin/dashboard/basicsetup/store', [DashboardController::class, 'basicSetupStore'])->name('setting.basic.store');



Route::get('/admin/dashboard/themesetting', [DashboardController::class, 'themeSetting'])->name('themesetting');
Route::post('/admin/dashboard/themesetting/store', [DashboardController::class, 'themeSettingStore'])->name('themesetting.store');
Route::get('/admin/dashboard/locationcss', [DashboardController::class, 'locationCss'])->name('locationcss');
Route::post('/admin/dashboard/locationcss/store', [DashboardController::class, 'locationCssstore'])->name('locationcss.store');

Route::get('/admin/dashboard/privacy-and-terms', [DashboardController::class, 'privacy'])->name('privacyandterms');
Route::post('/admin/dashboard/privacy-and-terms', [DashboardController::class, 'privacyStore'])->name('privacy.store');

Route::post('/hero-store', [DashboardController::class, 'heroStore'])->name('hero.store');
Route::post('/location-store', [DashboardController::class, 'locationStore'])->name('location.store');

// locale
Route::get('/lang/{locale}', [LanguageController::class, 'swap']);
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');

Route::get('/create-storage-link', function () {
    try {
        Artisan::call('storage:link');
        return 'Storage link created successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});