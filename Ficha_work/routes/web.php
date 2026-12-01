<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FichajeController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Páginas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [Controller::class, 'index'])->name('home');
Route::get('FichaWork/Home', [Controller::class, 'index']);

// SEO: robots.txt y sitemap.xml dinámicos
Route::get('/robots.txt', [Controller::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [Controller::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
| TODO (backend): añadir middleware 'guest' a login/registro y 'auth' a logout.
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel del administrador  (/admin/...)
|--------------------------------------------------------------------------
| TODO (backend): proteger el grupo con ->middleware(['auth', 'rol:admin']).
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('empresas', EmpresaController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('trabajadores', TrabajadorController::class)
        ->parameters(['trabajadores' => 'trabajador']);
    Route::resource('horarios', HorarioController::class)->except('show');

    Route::resource('fichajes', FichajeController::class)->only(['index', 'show']);
    Route::resource('informes', InformeController::class)->only(['index', 'show']);
});

/*
|--------------------------------------------------------------------------
| Panel del trabajador  (/trabajador/...)
|--------------------------------------------------------------------------
| TODO (backend): proteger el grupo con ->middleware(['auth']).
*/
Route::prefix('trabajador')->name('trabajador.')->group(function () {
    Route::get('/', [DashboardController::class, 'trabajador'])->name('dashboard');

    Route::get('/fichaje', [FichajeController::class, 'trabajador'])->name('fichaje');
    Route::post('/fichaje/entrada', [FichajeController::class, 'entrada'])->name('fichaje.entrada');
    Route::post('/fichaje/pausa', [FichajeController::class, 'pausa'])->name('fichaje.pausa');
    Route::post('/fichaje/salida', [FichajeController::class, 'salida'])->name('fichaje.salida');

    Route::get('/historial', [HistorialController::class, 'index'])->name('historial');

    Route::resource('incidencias', IncidenciaController::class)->only(['index', 'create', 'store']);

    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'password'])->name('perfil.password');
});
