<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

// Ruta principal
Route::get('/', function () {
    return "Actividad Query Builder - Usa las siguientes rutas para probar las consultas";
});

// Ruta para insertar datos de prueba (EJECUTAR PRIMERO)
Route::get('/insertar-datos', [ConsultasController::class, 'insertarDatosPrueba']);

// Rutas para cada consulta de la actividad
Route::get('/pedidos-usuario-2', [ConsultasController::class, 'pedidosUsuario2']);
Route::get('/pedidos-con-usuarios', [ConsultasController::class, 'pedidosConUsuarios']);
Route::get('/pedidos-rango-100-250', [ConsultasController::class, 'pedidosRango100a250']);
Route::get('/usuarios-con-r', [ConsultasController::class, 'usuariosConR']);
Route::get('/total-pedidos-usuario-5', [ConsultasController::class, 'totalPedidosUsuario5']);
Route::get('/pedidos-ordenados', [ConsultasController::class, 'pedidosOrdenados']);
Route::get('/suma-total-pedidos', [ConsultasController::class, 'sumaTotalPedidos']);
Route::get('/pedido-mas-economico', [ConsultasController::class, 'pedidoMasEconomico']);
Route::get('/pedidos-agrupados', [ConsultasController::class, 'pedidosAgrupadosPorUsuario']);