<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================
// DASHBOARD (protegido por auth)
// Acepta tanto "/" como "/inicio" para que funcionen los enlaces
// del menú, del logo y del breadcrumb sin tocar las vistas.
// ============================================================
$routes->get('/',       'getInicio::inicio', ['filter' => 'auth']);
$routes->get('inicio',  'getInicio::inicio', ['filter' => 'auth']);

// ============================================================
// AUTENTICACIÓN
// ============================================================
$routes->get('login',          'getAutenticar::login');
$routes->post('acceder',       'getAutenticar::acceder');
$routes->get('logout_confirm', 'getAutenticar::logout_confirm', ['filter' => 'auth']);
$routes->get('logout',         'getAutenticar::logout');

// ============================================================
// VEHÍCULOS (BC-1)
// ============================================================
$routes->get('vehiculo_mostrar',                'getVehiculo::tabla_vehiculos_mostrar',             ['filter' => 'auth']);
$routes->get('vehiculo_insertar',               'getVehiculo::tabla_vehiculos_insertar',            ['filter' => 'auth:80,90,100']);
$routes->post('vehiculo_guardar',               'getVehiculo::tabla_vehiculos_guardar',             ['filter' => 'auth:80,90,100']);
$routes->get('vehiculo_editar/(:num)',          'getVehiculo::tabla_vehiculo_editar/$1',            ['filter' => 'auth:80,90,100']);
$routes->post('vehiculo_actualizar/(:num)',     'getVehiculo::tabla_vehiculo_actualizar/$1',        ['filter' => 'auth:80,90,100']);
$routes->get('vehiculo_eliminar_confirm/(:num)', 'getVehiculo::tabla_vehiculo_eliminar_confirm/$1', ['filter' => 'auth:90,100']);
$routes->post('vehiculo_eliminar/(:num)',       'getVehiculo::tabla_vehiculo_eliminar/$1',          ['filter' => 'auth:90,100']);

// ============================================================
// ROLES
// ============================================================
$routes->get('rol_mostrar', 'getRol::tabla_rol_mostrar', ['filter' => 'auth:100']);
$routes->get('rol_insertar', 'getRol::tabla_rol_insertar', ['filter' => 'auth:100']);
$routes->post('rol_guardar', 'getRol::tabla_rol_guardar', ['filter' => 'auth:100']);
$routes->get('rol_editar/(:num)', 'getRol::tabla_rol_editar/$1', ['filter' => 'auth:100']);
$routes->post('rol_actualizar/(:num)', 'getRol::tabla_rol_actualizar/$1', ['filter' => 'auth:100']);
$routes->get('rol_eliminar_confirm/(:num)', 'getRol::tabla_rol_eliminar_confirm/$1', ['filter' => 'auth:100']);
$routes->post('rol_eliminar/(:num)', 'getRol::tabla_rol_eliminar/$1', ['filter' => 'auth:100']);

// ============================================================
// MÓDULOS PENDIENTES (añadir cuando existan los controladores)
// ============================================================
// UEB
// $routes->get('ueb_mostrar', 'getUeb::tabla_ueb_mostrar', ['filter' => 'auth']);
//
// ============================================================
// CHOFERES
// ============================================================
$routes->get('chofer_mostrar',              'getChofer::tabla_chofer_mostrar',             ['filter' => 'auth']);
$routes->get('chofer_insertar',             'getChofer::tabla_chofer_insertar',            ['filter' => 'auth:70,80,90,100']);
$routes->post('chofer_guardar',             'getChofer::tabla_chofer_guardar',             ['filter' => 'auth:70,80,90,100']);
$routes->get('chofer_editar/(:num)',        'getChofer::tabla_chofer_editar/$1',           ['filter' => 'auth:70,80,90,100']);
$routes->post('chofer_actualizar/(:num)',   'getChofer::tabla_chofer_actualizar/$1',       ['filter' => 'auth:70,80,90,100']);
$routes->get('chofer_eliminar_confirm/(:num)', 'getChofer::tabla_chofer_eliminar_confirm/$1', ['filter' => 'auth:90,100']);
$routes->post('chofer_eliminar/(:num)',     'getChofer::tabla_chofer_eliminar/$1',         ['filter' => 'auth:90,100']);
//
// TARJETAS
// $routes->get('tarjeta_mostrar', 'getTarjeta::tabla_tarjeta_mostrar', ['filter' => 'auth']);
//
// MOVIMIENTOS
// $routes->get('movimiento_mostrar', 'getMovimiento::tabla_movimiento_mostrar', ['filter' => 'auth']);
// $routes->get('movimiento_pendientes', 'getMovimiento::tabla_movimiento_pendientes', ['filter' => 'auth:90,100']);
//
// VIAJES
// $routes->get('viaje_mostrar', 'getViaje::tabla_viaje_mostrar', ['filter' => 'auth']);
//
// CIERRES
// $routes->get('cierre_mostrar', 'getCierre::tabla_cierre_mostrar', ['filter' => 'auth']);
//
// PRECIOS
// $routes->get('precio_mostrar', 'getPrecio::tabla_precio_mostrar', ['filter' => 'auth']);
//
// USUARIOS
// $routes->get('usuario_mostrar', 'getUsuario::tabla_usuario_mostrar', ['filter' => 'auth:100']);
//
// AUDITORÍA
// $routes->get('auditoria_mostrar', 'getAuditoria::tabla_auditoria_mostrar', ['filter' => 'auth:100']);
//
// REPORTES SIEN
// $routes->get('reporte_mostrar', 'getReporte::tabla_reporte_mostrar', ['filter' => 'auth']);