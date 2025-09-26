<?php
define('ROOT_PATH', dirname(__DIR__) . '/');

// Configuración de la base de datos PostgreSQL
define('DB_DRIVER', 'pgsql');
define('DB_HOST', 'localhost');
define('DB_NAME', 'tesis_ventas_inventario');
define('DB_USER', 'postgres');
define('DB_PASS', 'obed123');

// URL base del proyecto
define('BASE_URL', '/sistema-ventas-tesis/public/');


ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload simple de clases 
spl_autoload_register(function ($clase) {
    $archivo = ROOT_PATH . 'app/' . str_replace('\\', '/', $clase) . '.php';
    if (file_exists($archivo)) {
        require_once $archivo;
    }
});

function redirect($url_path = '') {
    header('Location: ' . BASE_URL . $url_path);
    exit();
}


use App\Core\Session;


Session::init(); 