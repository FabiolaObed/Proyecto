<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ProveedorModel;

class ProveedorController extends Controller {

    public function __construct() {
        $this->checkAuth();
        // Restricción: Solo Administrador (1) para gestión completa de proveedores.
        if (Session::getRoleId() != 1) {
            redirect('dashboard/index'); 
        }
    }
    
    /**
     * Muestra la lista de proveedores (ruta: /proveedor/index)
     */
    public function index() {
        $proveedorModel = $this->model('ProveedorModel');
        $data['proveedores'] = $proveedorModel->getAllProveedores();

        $this->view('proveedor/index', $data); 
    }

    /**
     * Muestra el formulario de creación/edición (ruta: /proveedor/crear)
     */
    public function crear() {
        $this->view('proveedor/form_proveedor');
    }
    
    /**
     * Muestra el formulario para editar un proveedor existente (ruta: /proveedor/editar/{id})
     */
    public function editar($id = null) {
        if (empty($id)) redirect('proveedor/index');

        $proveedorModel = $this->model('ProveedorModel');
        $data['proveedor'] = $proveedorModel->getProveedorById($id);

        if (!$data['proveedor']) redirect('proveedor/index');

        $this->view('proveedor/form_proveedor', $data);
    }

    /**
     * Procesa la creación o actualización de un proveedor (ruta: /proveedor/guardar)
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('proveedor/index');

        // Determinar si es Edición o Creación
        $id = filter_input(INPUT_POST, 'id_proveedor', FILTER_VALIDATE_INT);

        $data = [
            'empresa' => filter_input(INPUT_POST, 'empresa', FILTER_SANITIZE_STRING),
            'nombre_contacto' => filter_input(INPUT_POST, 'nombre_contacto', FILTER_SANITIZE_STRING),
            'telefono' => filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        ];

        $proveedorModel = $this->model('ProveedorModel');
        $resultado = false;

        if ($id) {
            $resultado = $proveedorModel->updateProveedor($id, $data);
            $mensaje = $resultado ? "Proveedor actualizado." : "Error al actualizar.";
        } else {
            $resultado = $proveedorModel->createProveedor($data);
            $mensaje = $resultado ? "Proveedor creado." : "Error al crear.";
        }
        
        Session::setFlash($mensaje, $resultado ? 'success' : 'error');
        redirect('proveedor/index');
    }
}