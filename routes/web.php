<?php

use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminStatsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteEventController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\RecordPageVisit;
use Illuminate\Support\Facades\Route;

// ─── Rutas públicas (cada visita se cuenta de forma anónima)
Route::middleware(RecordPageVisit::class)->group(function () {
    Route::get('/', fn () => view('main'))->name('home');
    Route::get('/diseno', [ServiceController::class, 'design'])->name('design');
    Route::get('/ciberseguridad', [ServiceController::class, 'cybersecurity'])->name('cybersecurity');
    Route::get('/servicios-tecnicos', [ServiceController::class, 'technicalServices'])->name('technical.services');
    Route::get('/contacto', [ContactController::class, 'show'])->name('contact');
    Route::view('/politica-de-datos', 'privacy')->name('privacy');
});

Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::post('/estadisticas/evento', [SiteEventController::class, 'store'])->name('site-events.store')->middleware('throttle:30,1');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// ─── Auth admin
Route::get('/admin', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin', [AdminController::class, 'login'])->name('admin.login.post')->middleware('throttle:5,1');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin'])->group(function () {
    // Servicios
    Route::get('/admin/services', [ServiceController::class, 'index'])->name('admin.services');
    Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/admin/services/{service}', [ServiceController::class, 'show'])->name('admin.services.show');
    Route::delete('/admin/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Mensajes de contacto
    Route::get('/admin/contacts', [AdminContactController::class, 'index'])->name('admin.contacts');
    Route::get('/admin/contacts/{contact}', [AdminContactController::class, 'show'])->name('admin.contacts.show');
    Route::delete('/admin/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('admin.contacts.destroy');

    // Estadísticas
    Route::get('/admin/estadisticas', [AdminStatsController::class, 'index'])->name('admin.stats');

    // Portafolio: privado mientras muestre demos; al publicarlo se saca de este grupo y se agrega al menú y al sitemap
    Route::get('/portafolio', [PortfolioController::class, 'index'])->name('portfolio');
});
