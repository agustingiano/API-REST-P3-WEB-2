<?php
require_once './libs/router/router.php';
require_once './api/controllers/equiposApiController.php';
require_once './api/controllers/authApiController.php';
require_once './libs/jwt/jwt.middleware.php';

$router = new Router();
//ESTO VERIFICA SI EL TOKEN ES VALIDO EN LAS REQ PROTEGIDAS
$router->addMiddleware(new JWTMiddleware());
$router->addRoute('token', 'GET', 'AuthApiController', 'getToken');

//RUTAS PUBLICAS, NO REQUIEREN TOKEN
$router->addRoute('equipos', 'GET', 'EquiposApiController', 'getAll');
$router->addRoute('equipos/:id', 'GET', 'EquiposApiController', 'get');

//RUTAS PROTEGIDAS, REQUIEREN TOKEN VALIDO
$router->addRoute('equipos', 'POST', 'EquiposApiController', 'create');
$router->addRoute('equipos/:id', 'PUT', 'EquiposApiController', 'update');
$router->addRoute('equipos/:id', 'DELETE', 'EquiposApiController', 'delete');

$router->route($_GET["resource"], $_SERVER['REQUEST_METHOD']);