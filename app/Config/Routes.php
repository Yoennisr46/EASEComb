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
$routes->get('buscar', 'getModulo::buscar', ['filter' => 'auth']);

// ============================================================
// AUTENTICACIÓN
// ============================================================
$routes->get('login',          'getAutenticar::login');
$routes->post('acceder',       'getAutenticar::acceder', ['filter'=>'csrf']);
$routes->get('logout_confirm', 'getAutenticar::logout_confirm', ['filter' => 'auth']);
$routes->get('logout',         'getAutenticar::logout');

// ============================================================
// VEHÍCULOS (BC-1)
// ============================================================
$routes->get('vehiculo_mostrar',                'getVehiculo::tabla_vehiculos_mostrar',             ['filter' => 'auth']);
$routes->get('vehiculo_insertar',               'getVehiculo::tabla_vehiculos_insertar',            ['filter' => 'auth:70,80,90,100']);
$routes->post('vehiculo_guardar',               'getVehiculo::tabla_vehiculos_guardar',             ['filter' => ['auth:80,90,100','csrf']]);
$routes->get('vehiculo_editar/(:num)',          'getVehiculo::tabla_vehiculo_editar/$1',            ['filter' => 'auth:70,80,90,100']);
$routes->post('vehiculo_actualizar/(:num)',     'getVehiculo::tabla_vehiculo_actualizar/$1',        ['filter' => ['auth:80,90,100','csrf']]);
$routes->get('vehiculo_eliminar_confirm/(:num)', 'getVehiculo::tabla_vehiculo_eliminar_confirm/$1', ['filter' => 'auth:90,100']);
$routes->post('vehiculo_eliminar/(:num)',       'getVehiculo::tabla_vehiculo_eliminar/$1',          ['filter' => ['auth:90,100','csrf']]);

// ============================================================
// ROLES
// ============================================================
$routes->get('rol_mostrar', 'getRol::tabla_rol_mostrar', ['filter' => 'auth:100']);
$routes->get('rol_insertar', 'getRol::tabla_rol_insertar', ['filter' => 'auth:100']);
$routes->post('rol_guardar', 'getRol::tabla_rol_guardar', ['filter' => ['auth:100','csrf']]);
$routes->get('rol_editar/(:num)', 'getRol::tabla_rol_editar/$1', ['filter' => 'auth:100']);
$routes->post('rol_actualizar/(:num)', 'getRol::tabla_rol_actualizar/$1', ['filter' => ['auth:100','csrf']]);
$routes->get('rol_eliminar_confirm/(:num)', 'getRol::tabla_rol_eliminar_confirm/$1', ['filter' => 'auth:100']);
$routes->post('rol_eliminar/(:num)', 'getRol::tabla_rol_eliminar/$1', ['filter' => ['auth:100','csrf']]);

// ============================================================
// MÓDULOS COMPLETOS (controlador común con CRUD validado)
// ============================================================
// UEB
$routes->get('ueb_mostrar', 'getModulo::mostrar/ueb', ['filter'=>'auth:80,90,100']);
$routes->get('ueb_insertar', 'getModulo::nuevo/ueb', ['filter'=>'auth:90,100']);
$routes->post('ueb_guardar', 'getModulo::guardar/ueb', ['filter'=>['auth:90,100','csrf']]);
$routes->get('ueb_editar/(:num)', 'getModulo::editar/ueb/$1', ['filter'=>'auth:90,100']);
$routes->post('ueb_actualizar/(:num)', 'getModulo::actualizar/ueb/$1', ['filter'=>['auth:90,100','csrf']]);
$routes->post('ueb_eliminar/(:num)', 'getModulo::eliminar/ueb/$1', ['filter'=>['auth:100','csrf']]);

// TARJETAS
$routes->get('tarjeta_mostrar', 'getModulo::mostrar/tarjeta', ['filter'=>'auth']);
$routes->get('tarjeta_insertar', 'getModulo::nuevo/tarjeta', ['filter'=>'auth:70,80,90,100']);
$routes->post('tarjeta_guardar', 'getModulo::guardar/tarjeta', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->get('tarjeta_editar/(:num)', 'getModulo::editar/tarjeta/$1', ['filter'=>'auth:80,90,100']);
$routes->post('tarjeta_actualizar/(:num)', 'getModulo::actualizar/tarjeta/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->post('tarjeta_eliminar/(:num)', 'getModulo::eliminar/tarjeta/$1', ['filter'=>['auth:90,100','csrf']]);

// MOVIMIENTOS Y APROBACIONES
$routes->get('movimiento_mostrar', 'getModulo::mostrar/movimiento', ['filter'=>'auth']);
$routes->get('movimiento_insertar', 'getModulo::nuevo/movimiento', ['filter'=>'auth:70,80,90,100']);
$routes->post('movimiento_guardar', 'getModulo::guardar/movimiento', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->get('movimiento_pendientes', 'getModulo::pendientes', ['filter'=>'auth']);
$routes->post('movimiento_aprobar/(:num)', 'getModulo::aprobar/$1', ['filter'=>['auth:90','csrf']]);
$routes->post('movimiento_rechazar/(:num)', 'getModulo::rechazar/$1', ['filter'=>['auth:90','csrf']]);
$routes->post('movimiento_eliminar/(:num)', 'getModulo::eliminar/movimiento/$1', ['filter'=>['auth:100','csrf']]);

// VIAJES
$routes->get('viaje_mostrar', 'getModulo::mostrar/viaje', ['filter'=>'auth']);
$routes->get('viaje_insertar', 'getModulo::nuevo/viaje', ['filter'=>'auth:70,80,90,100']);
$routes->post('viaje_guardar', 'getModulo::guardar/viaje', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->get('viaje_editar/(:num)', 'getModulo::editar/viaje/$1', ['filter'=>'auth:70,80,90,100']);
$routes->post('viaje_actualizar/(:num)', 'getModulo::actualizar/viaje/$1', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->post('viaje_eliminar/(:num)', 'getModulo::eliminar/viaje/$1', ['filter'=>['auth:90,100','csrf']]);

// CIERRES Y REPORTES
$routes->get('cierre_mostrar', 'getModulo::mostrar/cierre', ['filter'=>'auth']);
$routes->get('cierre_nuevo', 'getModulo::cierreNuevo', ['filter'=>'auth:90']);
$routes->post('cierre_guardar', 'getModulo::cierreGuardar', ['filter'=>['auth:90','csrf']]);
$routes->get('reporte_mostrar', 'getModulo::reporte', ['filter'=>'auth']);
$routes->get('reporte_rendimiento', 'getModulo::rendimiento', ['filter'=>'auth']);

// PRECIOS
$routes->get('precio_mostrar', 'getModulo::mostrar/precio', ['filter'=>'auth:80,90,100']);
$routes->get('precio_insertar', 'getModulo::nuevo/precio', ['filter'=>'auth:90,100']);
$routes->post('precio_guardar', 'getModulo::guardar/precio', ['filter'=>['auth:90,100','csrf']]);
$routes->get('precio_editar/(:num)', 'getModulo::editar/precio/$1', ['filter'=>'auth:90,100']);
$routes->post('precio_actualizar/(:num)', 'getModulo::actualizar/precio/$1', ['filter'=>['auth:90,100','csrf']]);
$routes->post('precio_eliminar/(:num)', 'getModulo::eliminar/precio/$1', ['filter'=>['auth:100','csrf']]);

// USUARIOS
$routes->get('usuario_mostrar', 'getModulo::mostrar/usuario', ['filter'=>'auth:100']);
$routes->get('usuario_insertar', 'getModulo::nuevo/usuario', ['filter'=>'auth:100']);
$routes->post('usuario_guardar', 'getModulo::guardar/usuario', ['filter'=>['auth:100','csrf']]);
$routes->get('usuario_editar/(:num)', 'getModulo::editar/usuario/$1', ['filter'=>'auth:100']);
$routes->post('usuario_actualizar/(:num)', 'getModulo::actualizar/usuario/$1', ['filter'=>['auth:100','csrf']]);
$routes->post('usuario_eliminar/(:num)', 'getModulo::eliminar/usuario/$1', ['filter'=>['auth:100','csrf']]);

// PERFIL DE USUARIO (basado en la tabla usuario vigente)
$routes->get('perfil_mostrar/(:num)', 'getModulo::perfilMostrar/$1', ['filter'=>'auth']);
$routes->get('perfil_editar/(:num)', 'getModulo::perfilEditar/$1', ['filter'=>'auth']);
$routes->post('perfil_actualizar/(:num)', 'getModulo::perfilActualizar/$1', ['filter'=>['auth','csrf']]);

// AUDITORÍA (solo lectura: los registros no se eliminan)
$routes->get('auditoria_mostrar', 'getModulo::mostrar/auditoria', ['filter'=>'auth:100']);

// ============================================================
// CHOFERES
// ============================================================
$routes->get('chofer_mostrar',              'getChofer::tabla_chofer_mostrar',             ['filter' => 'auth']);
$routes->get('chofer_insertar',             'getChofer::tabla_chofer_insertar',            ['filter' => 'auth:70,80,90,100']);
$routes->post('chofer_guardar',             'getChofer::tabla_chofer_guardar',             ['filter' => ['auth:70,80,90,100','csrf']]);
$routes->get('chofer_editar/(:num)',        'getChofer::tabla_chofer_editar/$1',           ['filter' => 'auth:70,80,90,100']);
$routes->post('chofer_actualizar/(:num)',   'getChofer::tabla_chofer_actualizar/$1',       ['filter' => ['auth:70,80,90,100','csrf']]);
$routes->get('chofer_eliminar_confirm/(:num)', 'getChofer::tabla_chofer_eliminar_confirm/$1', ['filter' => 'auth:90,100']);
$routes->post('chofer_eliminar/(:num)',     'getChofer::tabla_chofer_eliminar/$1',         ['filter' => ['auth:90,100','csrf']]);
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