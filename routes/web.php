<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistroClienteController;
use App\Http\Controllers\CuentaClienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Models\Pedido;
use App\Http\Controllers\MovimientoFinancieroController;
use App\Http\Controllers\CompraInventarioController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\AsistenteController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas CRUD Categoria
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Registro público exclusivo para clientes (nunca asigna permisos administrativos).
Route::middleware('guest')->group(function (): void {
    Route::get('/registro', [RegistroClienteController::class, 'create'])->name('registro.create');
    Route::post('/registro', [RegistroClienteController::class, 'store'])
        ->middleware('throttle:5,1')->name('registro.store');
});

Route::get('/mi-cuenta', [CuentaClienteController::class, 'index'])
    ->middleware('auth')->name('cuenta.index');

Route::get('/panel', function () {
    return view('panel', [
        'nombre' => \Illuminate\Support\Facades\Auth::user()->nombre,
    ]);
})->middleware(['auth', 'solo.personal'])->name('panel.index');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/admin', function () {
    return 'Bienvenido al área administrativa de LÚMINA.';
})->middleware(['auth', 'solo.admin']);

Route::get('/categorias', [CategoriaController::class, 'index'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.index');

Route::get('/categorias/crear', [CategoriaController::class, 'create'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.create');

Route::post('/categorias', [CategoriaController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.store');

Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.edit');

Route::patch('/categorias/{categoria}', [CategoriaController::class, 'update'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.update');

Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
    ->middleware(['auth', 'solo.admin'])
    ->name('categorias.destroy');

// Rutas CRUD Producto
Route::get('/productos', [ProductoController::class, 'index'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.index');

Route::get('/productos/crear', [ProductoController::class, 'create'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.create');

Route::post('/productos', [ProductoController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.store');

Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.edit');

Route::patch('/productos/{producto}', [ProductoController::class, 'update'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.update');

Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
    ->middleware(['auth', 'solo.admin'])
    ->name('productos.destroy');

Route::get('/clientes', [ClienteController::class, 'index'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.index');

Route::get('/clientes/crear', [ClienteController::class, 'create'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.create');

Route::post('/clientes', [ClienteController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.store');

Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.edit');

Route::patch('/clientes/{cliente}', [ClienteController::class, 'update'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.update');

Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])
    ->middleware(['auth', 'solo.admin'])
    ->name('clientes.destroy');

Route::get('/pedidos/crear', [PedidoController::class, 'create'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.create');

Route::post('/pedidos', [PedidoController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.store');

Route::get('/pedidos', [PedidoController::class, 'index'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.index');

Route::patch('/pedidos/{id}/confirmar', [PedidoController::class, 'confirmar'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.confirmar');

Route::patch('/pedidos/{id}/entregar', [PedidoController::class, 'entregar'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.entregar');

Route::patch('/pedidos/{id}/cancelar', [PedidoController::class, 'cancelar'])
    ->middleware(['auth', 'solo.admin'])
    ->name('pedidos.cancelar');

Route::get('/finanzas', [MovimientoFinancieroController::class, 'index'])
    ->middleware(['auth', 'solo.admin'])
    ->name('finanzas.index');

Route::post('/finanzas', [MovimientoFinancieroController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('finanzas.store');

Route::get('/compras/crear', [CompraInventarioController::class, 'create'])
    ->middleware(['auth', 'solo.admin'])
    ->name('compras.create');

Route::post('/compras', [CompraInventarioController::class, 'store'])
    ->middleware(['auth', 'solo.admin'])
    ->name('compras.store');

// Catálogo público de LÚMINA
Route::get('/catalogo', [CatalogoController::class, 'index'])
    ->name('catalogo.index');

Route::get('/catalogo/{producto}', [CatalogoController::class, 'show'])
    ->name('catalogo.show');

require __DIR__.'/tienda.php';

/*
|--------------------------------------------------------------------------
| Asistente Inteligente LÚMINA
|--------------------------------------------------------------------------
| Permite a visitantes y usuarios consultar al asistente Gemini.
*/

Route::post('/asistente/preguntar', [
    AsistenteController::class,
    'responder'
])
->middleware('throttle:10,1')
->name('asistente.preguntar');