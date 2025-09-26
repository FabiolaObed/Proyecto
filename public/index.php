<?php

// Carga TODO: Constantes, Autoload, e Inicialización de Sesión
require_once dirname(__DIR__) . '/config/config.php';

use App\Core\Router;

// Inicializa el Router para manejar la petición HTTP

$router = new Router();


?>