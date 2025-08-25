<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//Rutas Empleados
$routes->get('/', 'Home::index');
$routes->get('empleados','EmpleadoController::index');
$routes->post('agregar_empleado','EmpleadoController::agregarEmpleado');
$routes->get('eliminar_empleado/(:num)', 'EmpleadoController::eliminar/$1');
$routes->get('buscar_empleado/(:num)', 'EmpleadoController::buscar/$1');
$routes->post('editar_empleado','EmpleadoController::editar');


// Rutas Puestos

$routes->get('puestos','PuestoController::index');
$routes->post('agregar_puesto','PuestoController::agregarPuesto');
$routes->get('eliminar_puesto/(:num)','PuestoController::eliminar/$1');
$routes->get('buscar_puesto/(:num)','PuestoController::buscar/$1');
$routes->post('editar_puesto','PuestoController::editar');


// Rutas Marcas
$routes->get('marcas','MarcaController::index');
$routes->post('agregar_marca','MarcaController::agregarMarca');
$routes->get('eliminar_marca/(:num)','MarcaController::eliminar/$1');
$routes->get('buscar_marca/(:num)','MarcaController::buscar/$1');
$routes->post('editar_marca','MarcaController::editar');

//Rutas Roles
$routes->get('roles', 'RolController::index');
$routes->post('agregar_rol','RolController::agregarRol');
$routes->get('eliminar_rol/(:num)','RolController::eliminar/$1');
$routes->get('buscar_rol/(:num)','RolController::buscar/$1');
$routes->post('editar_rol','RolController::editar');

//Rutas tipo de equipo
$routes->get('tipo_equipo', 'TipoEquipoController::index');
$routes->post('agregar_tipo', 'TipoEquipoController::agregarTipoEquipo');
$routes->get('eliminar_tipo/(:num)', 'TipoEquipoController::eliminar/$1');
$routes->get('buscar_tipo/(:num)', 'TipoEquipoController::buscar/$1');
$routes->post('editar_tipo', 'TipoEquipoController::editar');   


//Rutas Usuarios
$routes->get('usuarios', 'UsuarioController::index');
$routes->post('agregar_usuario', 'UsuarioController::agregarUsuario');
$routes->get('eliminar_usuario/(:num)', 'UsuarioController::eliminar/$1');
$routes->get('buscar_usuario/(:num)', 'UsuarioController::buscar/$1');
$routes->post('editar_usuario', 'UsuarioController::editar');
   

// Rutas Equipos
$routes->get('equipos', 'EquipoController::index');
$routes->post('agregar_equipo', 'EquipoController::agregarEquipo');
$routes->get('eliminar_equipo/(:num)', 'EquipoController::eliminar/$1');
$routes->get('buscar_equipo/(:num)', 'EquipoController::buscar/$1');
$routes->post('editar_equipo', 'EquipoController::editar'); 