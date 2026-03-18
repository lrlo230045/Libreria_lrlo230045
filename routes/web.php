<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

route::middleware(['auth'])->group(function(){
    //generar rutas de todos los metodos del controlador 
    Route::resource('libros', LibroController::class);
});

//Crear ruta para la vista de actualización de un registro
Route::get('/libros/{id}/edit', [
    LibroController::class, 'edit'
])->name('libros.edit'); 

//Crear ruta para actualizar el registro
Route::put('/libros/{id}', [
    LibroController::class, 'update'
])->name("libros.update");

//Ruta para el formulario de registro
Route::get('/registro',[
    AuthController::class,'registerForm'
])->name('registro');

//Ruta para ejecutar el formulario
Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');

//Ruta para manejar la vista del inicio de sesión
Route::get('/acceso',[
    AuthController::class,'loginForm'
])->name('acceso');

//Ruta para manejar los datos del inicio de sesión
Route::post('/acceso',[
    AuthController::class, 'login'
])->name('acceso.store');// El punto store no es necesariamente que asi se llame(se puede llamar punto guardar)

//Ruta para cerrar sesión
Route::post('/cerrar',[
    AuthController::class, 'logout'
])->name('cerrar');

Route::middleware(['auth','admin'])->group(function(){
    Route::get('/admin-dashboard', [
    AuthController::class,'adminDashboard'
    ])->name('admin-dashboard');
});