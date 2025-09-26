<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\VentaModel;

class CierreController extends Controller {

    public function __construct() {
        $this->checkAuth();
    }
    
    
    public function caja() {
        // Restricción por Rol: Solo Admin (1) y Vendedor (2)
        if (Session::getRoleId() != 1 && Session::getRoleId() != 2) {
            redirect('dashboard/index'); 
        }

       
        $ventaModel = $this->model('VentaModel');
       
        $this->view('cierre/caja');
    }

   
    public function reportes() {
        // Restricción por Rol: Solo Administrador (1)
        if (Session::getRoleId() != 1) {
            redirect('dashboard/index'); 
        }

       
        $data['titulo'] = "Reportes Financieros";
        $data['info'] = "Aquí se mostrarían gráficas y tablas de desempeño, incluyendo el ahorro generado por el ROP implementado.";

        $this->view('cierre/reportes', $data);
    }
}