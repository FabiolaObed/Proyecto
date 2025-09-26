<?php
namespace App\Controllers;

use App\Core\Controller;

class ErrorController extends Controller {

    /**
     * Muestra la vista 404 para cualquier ruta no mapeada.
     */
    public function notFound() {
        // Establecer el encabezado HTTP de error 404
        header("HTTP/1.0 404 Not Found");
        
        // Puedes pasar la ruta solicitada si es necesario:
        $requested_path = $_SERVER['REQUEST_URI'];

        $this->view('error/404', [
            'path' => $requested_path
        ]);
    }
}