<?php
namespace App\Core;

use App\Core\Session; 

class Controller {
    
   
    protected function checkAuth() {
        if (!Session::isLoggedIn()) {
            redirect('auth/login');
        }
    }

    /**
     * Carga el modelo especificado.
     * @param string $model Nombre del archivo del modelo (ej: 'UserModel')
     * @return object Instancia del modelo
     */
     protected function model($model) {
        $claseModel = 'App\\Models\\' . $model;
        if (!class_exists($claseModel)) {
            throw new \Exception("Error: Modelo '{$model}' no encontrado.");
        }
        return new $claseModel();
    }
    
    /**
     * 💡 NUEVO MÉTODO: Carga el servicio especificado.
     * @param string $service Nombre del archivo del servicio (ej: 'InventarioService')
     * @return object Instancia del servicio (Lógica de Negocio)
     */

    protected function service($service) {
        $claseService = 'App\\Services\\' . $service;
        
        if (!class_exists($claseService)) {
            throw new \Exception("Error: Servicio '{$service}' no encontrado.");
        }
        
        return new $claseService();
    }
    
    protected function view($view, $data = []) {
        $rutaView = ROOT_PATH . 'app/views/' . $view . '.php';
        
        if (file_exists($rutaView)) {
            // Convierte las claves del array $data en variables
            extract($data); 
            require_once $rutaView;
        } else {
            // Para la tesis, es importante mostrar dónde falló
            die("Error 404: Vista '{$view}' no encontrada en: " . $rutaView);
        }
    }
}