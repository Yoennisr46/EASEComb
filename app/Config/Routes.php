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
$routes->get('buscar', 'getBusqueda::buscar', ['filter' => 'auth']);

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
// MÓDULOS (controladores independientes con lógica CRUD compartida)
// ============================================================
// UEB
$routes->get('ueb_mostrar', 'getUeb::mostrar', ['filter'=>'auth:80,90,100']);
$routes->get('ueb_insertar', 'getUeb::insertar', ['filter'=>'auth:90,100']);
$routes->post('ueb_guardar', 'getUeb::guardar', ['filter'=>['auth:90,100','csrf']]);
$routes->get('ueb_editar/(:num)', 'getUeb::editar/$1', ['filter'=>'auth:90,100']);
$routes->post('ueb_actualizar/(:num)', 'getUeb::actualizar/$1', ['filter'=>['auth:90,100','csrf']]);
$routes->post('ueb_eliminar/(:num)', 'getUeb::eliminar/$1', ['filter'=>['auth:100','csrf']]);

// TARJETAS
$routes->get('tarjeta_mostrar', 'getTarjeta::mostrar', ['filter'=>'auth']);
$routes->get('tarjeta_insertar', 'getTarjeta::insertar', ['filter'=>'auth:70,80,90,100']);
$routes->post('tarjeta_guardar', 'getTarjeta::guardar', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->get('tarjeta_editar/(:num)', 'getTarjeta::editar/$1', ['filter'=>'auth:80,90,100']);
$routes->post('tarjeta_actualizar/(:num)', 'getTarjeta::actualizar/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->post('tarjeta_eliminar/(:num)', 'getTarjeta::eliminar/$1', ['filter'=>['auth:90,100','csrf']]);

// DESVINCULACIÓN DE TARJETAS: solicita Director Técnico; aprueba exclusivamente Director.
$routes->get('tarjeta_desvincular/(:num)', 'getTarjeta::solicitarDesvinculacionFormulario/$1', ['filter'=>'auth:80']);
$routes->post('tarjeta_desvincular_solicitar/(:num)', 'getTarjeta::solicitarDesvinculacion/$1', ['filter'=>['auth:80','csrf']]);
$routes->get('tarjeta_desvinculacion_pendientes', 'getTarjeta::desvinculacionesPendientes', ['filter'=>'auth:90']);
$routes->post('tarjeta_desvinculacion_aprobar/(:num)', 'getTarjeta::aprobarDesvinculacion/$1', ['filter'=>['auth:90','csrf']]);
$routes->post('tarjeta_desvinculacion_rechazar/(:num)', 'getTarjeta::rechazarDesvinculacion/$1', ['filter'=>['auth:90','csrf']]);

// MOVIMIENTOS Y APROBACIONES
$routes->get('movimiento_mostrar', 'getMovimiento::mostrar', ['filter'=>'auth']);
$routes->get('movimiento_insertar', 'getMovimiento::insertar', ['filter'=>'auth:70,80,90,100']);
$routes->post('movimiento_guardar', 'getMovimiento::guardar', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->get('movimiento_pendientes', 'getMovimiento::pendientes', ['filter'=>'auth:80,90,100']);
$routes->post('movimiento_aprobar/(:num)', 'getMovimiento::aprobar/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->post('movimiento_rechazar/(:num)', 'getMovimiento::rechazar/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->post('movimiento_eliminar/(:num)', 'getMovimiento::eliminar/$1', ['filter'=>['auth:100','csrf']]);

// VIAJES
$routes->get('viaje_mostrar', 'getViaje::mostrar', ['filter'=>'auth']);
$routes->get('viaje_insertar', 'getViaje::insertar', ['filter'=>'auth:70,80,90,100']);
$routes->post('viaje_guardar', 'getViaje::guardar', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->post('viaje_aprobar/(:num)', 'getViaje::aprobar/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->post('viaje_rechazar/(:num)', 'getViaje::rechazar/$1', ['filter'=>['auth:80,90,100','csrf']]);
$routes->get('viaje_cerrar/(:num)', 'getViaje::cerrarFormulario/$1', ['filter'=>'auth:70,80,90,100']);
$routes->post('viaje_cerrar_guardar/(:num)', 'getViaje::cerrar/$1', ['filter'=>['auth:70,80,90,100','csrf']]);
$routes->post('viaje_eliminar/(:num)', 'getViaje::eliminar/$1', ['filter'=>['auth:90,100','csrf']]);

// CIERRES Y REPORTES
$routes->get('cierre_mostrar', 'getCierre::mostrar', ['filter'=>'auth']);
$routes->get('cierre_nuevo', 'getCierre::nuevo', ['filter'=>'auth:90,100']);
$routes->post('cierre_guardar', 'getCierre::guardar', ['filter'=>['auth:90,100','csrf']]);
$routes->get('reporte_mostrar', 'getReporte::mostrar', ['filter'=>'auth']);
$routes->get('reporte_rendimiento', 'getReporte::rendimiento', ['filter'=>'auth']);

// PRECIOS
$routes->get('precio_mostrar', 'getPrecio::mostrar', ['filter'=>'auth:80,90,100']);
$routes->get('precio_insertar', 'getPrecio::insertar', ['filter'=>'auth:90,100']);
$routes->post('precio_guardar', 'getPrecio::guardar', ['filter'=>['auth:90,100','csrf']]);
$routes->get('precio_editar/(:num)', 'getPrecio::editar/$1', ['filter'=>'auth:90,100']);
$routes->post('precio_actualizar/(:num)', 'getPrecio::actualizar/$1', ['filter'=>['auth:90,100','csrf']]);
$routes->post('precio_eliminar/(:num)', 'getPrecio::eliminar/$1', ['filter'=>['auth:100','csrf']]);

// USUARIOS
$routes->get('usuario_mostrar', 'getUsuario::mostrar', ['filter'=>'auth:100']);
$routes->get('usuario_insertar', 'getUsuario::insertar', ['filter'=>'auth:100']);
$routes->post('usuario_guardar', 'getUsuario::guardar', ['filter'=>['auth:100','csrf']]);
$routes->get('usuario_editar/(:num)', 'getUsuario::editar/$1', ['filter'=>'auth:100']);
$routes->post('usuario_actualizar/(:num)', 'getUsuario::actualizar/$1', ['filter'=>['auth:100','csrf']]);
$routes->post('usuario_eliminar/(:num)', 'getUsuario::eliminar/$1', ['filter'=>['auth:100','csrf']]);

// PERFIL DE USUARIO (basado en la tabla usuario vigente)
$routes->get('perfil_mostrar/(:num)', 'getUsuario::perfilMostrar/$1', ['filter'=>'auth']);
$routes->get('perfil_editar/(:num)', 'getUsuario::perfilEditar/$1', ['filter'=>'auth']);
$routes->post('perfil_actualizar/(:num)', 'getUsuario::perfilActualizar/$1', ['filter'=>['auth','csrf']]);

// AUDITORÍA (solo lectura: los registros no se eliminan)
$routes->get('auditoria_mostrar', 'getAuditoria::mostrar', ['filter'=>'auth:100']);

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