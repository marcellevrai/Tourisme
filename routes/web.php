<?php

use App\Http\Controllers\Auth\VisiteurAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;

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

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');   
    Route::delete('/sites/{site}', [SiteController::class, 'destroy'])->name('sites.destroy');
    Route::delete('/admin/messages/{index}', [SiteController::class, 'deleteMessage'])->name('admin.deleteMessage');
    Route::post('/sites', [SiteController::class, 'store'])->name('sites.store');
    Route::get('/admin/messages', [DashboardController::class, 'afficherMessages'])->name('admin.messages');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

});

Route::prefix('visiteur')->group(function () {
    Route::get('/login', [VisiteurAuthController::class, 'showLogin'])->name('visiteur.login');
    Route::post('/login', [VisiteurAuthController::class, 'login']);
    Route::get('/register', [VisiteurAuthController::class, 'showRegister'])->name('visiteur.register');
    Route::post('/register', [VisiteurAuthController::class, 'register']);
    Route::post('/visiteur/logout', [VisiteurAuthController::class, 'logout'])->name('visiteur.logout');

    
});

Route::middleware(['auth:visiteur'])->prefix('visiteur')->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/contact', [SiteController::class, 'submitContact'])->name('contact.submit');


   
});
     
    Route::get('/visiteurdashboard', [DashboardController::class, 'VisiteurIndex'])->name('visiteur.dashboard');
    Route::get('/sites/{id}', [SiteController::class, 'show'])->name('sites.show');
    Route::get('/contact', [SiteController::class, 'showContact'])->name('contact.show');







require __DIR__.'/auth.php';
