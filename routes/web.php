<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CinetecaController;
use App\Http\Controllers\ClienteAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ComboController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DulceriaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PromocionController;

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

///////RUTAS PUBLICAS

///////INICIO
Route::get('/Cineteca',[CinetecaController::class,'cineteca']);

///////DULCERIA
Route::get('/Dulceria', [DulceriaController::class, 'dulceria']);

///////PRODUCTOS
Route::get('/Productos',[ProductoController::class, 'producto']);

///////CONTACTO
Route::get('/Contacto', [ContactoController::class, 'mostrar'])->name('contacto.form');
Route::post('/Contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');


/////REGISTRO DE CLIENTES
Route::get('/Registro', [ClienteController::class, 'formulario']);
Route::post('/Registrar_cliente', [ClienteController::class, 'insertar']);

/////AUTH DE CLIENTE POR CORREO
Route::get('/Login',[ClienteAuthController::class,'login'])->name('login');
Route::post('/Auth',[ClienteAuthController::class,'authenticate']);
Route::get('/Logout',[ClienteAuthController::class,'logout']);


//////RUTAS PRIVADAS
Route::middleware(['auth:cliente'])->group(function () {

///////PROMOCIONES
Route::get('/Promociones', [PromocionController::class, 'mostrar'])->name('promociones.mostrar');
Route::get('/promocion/{id}', [PromocionController::class, 'show'])->name('promociones.show');

///////COMBOS
Route::get('/Combos',[ComboController::class,'mostrar'])->name('combos.mostrar');
Route::get('/combos/{id}', [ComboController::class, 'show'])->name('combos.show');

///////PERFIL
Route::get('/Perfil/{id}', [PerfilController::class, 'show'])->name('Perfil.show');
Route::put('/Perfil/{id}', [PerfilController::class, 'update'])->name('Perfil.update');

///////CARRITO
Route::get('/carrito', [CartController::class, 'cart'])->name('cart.index');

Route::post('/carrito/add/{id}', [CartController::class, 'add'])->name('cart.add');

Route::post('/carrito/add-combo/{id}', [CartController::class, 'addCombo'])->name('cart.addCombo');

Route::put('/carrito/update/{id}', [CartController::class, 'update'])->name('cart.update');

Route::delete('/carrito/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

});