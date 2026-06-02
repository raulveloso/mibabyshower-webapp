<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Organizer\BabyShowerController;
use App\Http\Controllers\Organizer\DashboardController;
use App\Http\Controllers\Organizer\GiftController;
use App\Http\Controllers\Organizer\GuestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Route;

// Ruta pública (Visitantes / Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Rutas Públicas del Baby Shower (Usando el Slug)
// Se mantiene el prefijo /evento/ para URLs ordenadas y evitar colisiones
Route::get('/evento/{slug}', [PublicEventController::class, 'show'])->name('public.event.show');
Route::post('/evento/{slug}/rsvp', [PublicEventController::class, 'rsvp'])->name('public.event.rsvp');

// Ruta para reservas de regalos
Route::post('/evento/{slug}/reservar', [PublicEventController::class, 'reserveGift'])->name('public.event.reserve');

// Rutas protegidas genéricas (Perfil de usuario aplicable a todos los roles)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas exclusivas para el PADRE / ORGANIZADOR (Panel de control del evento)
Route::middleware(['auth', 'verified', 'role:organizer'])->prefix('organizer')->name('organizer.')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rutas resource para gestionar el evento, invitados y catálogo de regalos
    Route::resource('babyshowers', BabyShowerController::class);
    
    // Controladores inyectados de forma limpia (gracias a los "use" de la línea 6 y 7)
    Route::resource('guests', GuestController::class)->except(['show', 'create']);
    Route::resource('gifts', GiftController::class)->except(['show']);
});

// Rutas exclusivas para el ADMINISTRADOR (Dueño de la plataforma)
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Vista principal con métricas generales
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Ruta para que el Admin pueda forzar el cambio de estado de un evento
    Route::patch('/eventos/{babyShower}/estado', [AdminDashboardController::class, 'changeEventStatus'])->name('events.changeStatus');

    // Gestión de usuarios y cuentas (Activar, suspender, eliminar)
    // Sugerencia: Deberás crear un Admin\UserController
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['create', 'store']);
    Route::patch('/users/{user}/status', [\App\Http\Controllers\Admin\UserController::class, 'changeStatus'])->name('users.changeStatus');

    // Reportes de Actividad
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');

    // Configuraciones globales
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Gestión de incidencias o solicitudes de soporte
    Route::resource('tickets', \App\Http\Controllers\Admin\TicketController::class)->except(['create', 'store', 'destroy']);
});

// Archivo de rutas de autenticación de Breeze (Login, Register, Password Reset, etc.)
require __DIR__.'/auth.php';