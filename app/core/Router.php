<?php
namespace App\Core;

class Router {
    protected $controller = 'AuthController'; // Valor por defecto
    protected $method = 'login';             // Valor por defecto 
    protected $params = [];                  // Parámetros de la URL

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Determinar el Controller
        $controller_path = ROOT_PATH . 'app/controllers/' . (isset($url[0]) ? ucwords($url[0]) : '') . 'Controller.php';
        
        if (!empty($url) && file_exists($controller_path)) {
            $this->controller = ucwords($url[0]) . 'Controller';
            unset($url[0]);
        } else if (!empty($url)) {
            // 💡 Nuevo: Si el Controller NO existe, forzamos el controlador 404
            $this->controller = 'ErrorController';
            $this->method = 'notFound';
            // Guardamos la URL original como parámetro
            $this->params = $url ? array_values($url) : []; 
            // Saltamos la verificación de método y ejecución
            goto execute_controller;
        }

        // Instanciar el Controller
        $claseController = 'App\\Controllers\\' . $this->controller;
        $this->controller = new $claseController;

        // 2. Determinar el Método
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                // 💡 Nuevo: Si el Método NO existe en el Controller, forzamos el error 404
                $errorController = new \App\Controllers\ErrorController();
                call_user_func_array([$errorController, 'notFound'], $url);
                return; // Detenemos la ejecución
            }
        }

        // 3. Determinar los Parámetros restantes
        $this->params = $url ? array_values($url) : [];

        // 4. Ejecutar el Controller y el Método (Etiqueta de Salto)
        execute_controller:
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // ... (El método parseUrl() se mantiene igual)
    protected function parseUrl() {
        if (isset($_GET['url'])) {
            $url = filter_var($_GET['url'], FILTER_SANITIZE_URL);
            return explode('/', trim($url, '/'));
        }
        return [];
    }
}