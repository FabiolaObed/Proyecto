<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class UsuarioController extends Controller {

    public function __construct() {
        $this->checkAuth();
        // ⚠️ RESTRICCIÓN MÁXIMA: Solo el Administrador (ID 1) puede gestionar usuarios.
        if (Session::getRoleId() != 1) {
            redirect('dashboard/index'); 
        }
    }
    
    // =======================================================
    // I. CRUD: LISTADO y CREACIÓN
    // =======================================================

    /**
     * Muestra la lista de todos los usuarios (ruta: /usuario/index)
     */
    public function index() {
        $userModel = $this->model('UserModel');
        $data['usuarios'] = $userModel->getAllUsers();

        $this->view('usuario/index', $data); 
    }

    /**
     * Muestra el formulario para crear un nuevo usuario (ruta: /usuario/crear)
     */
    public function crear() {
        $userModel = $this->model('UserModel');
        $data = $userModel->getCatalogs(); // Obtiene roles y estados
        
        $this->view('usuario/form_usuario', $data);
    }
    
    /**
     * Procesa el formulario POST para guardar un nuevo usuario (ruta: /usuario/guardar)
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('usuario/crear');
        }

        // Sanitización de datos
        $data = [
            'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'password' => filter_input(INPUT_POST, 'password', FILTER_DEFAULT), // La contraseña se hashea en el Modelo
            'id_rol' => filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT),
            'id_estado' => filter_input(INPUT_POST, 'id_estado', FILTER_VALIDATE_INT)
        ];

        // Validación básica de campos requeridos
        if (empty($data['nombre']) || empty($data['email']) || strlen($data['password']) < 6) {
             // Deberías usar mensajes flash, pero por ahora redirigimos:
             redirect('usuario/crear'); 
        }
        
        $userModel = $this->model('UserModel');
        $id_nuevo = $userModel->createUser($data);

        if ($id_nuevo) {
            // Éxito
            redirect('usuario/index');
        } else {
            // Fallo (ej: email duplicado, error de BD)
            redirect('usuario/crear'); 
        }
    }
    
    // =======================================================
    // II. CRUD: EDICIÓN Y ELIMINACIÓN
    // =======================================================

    /**
     * Muestra el formulario para editar un usuario existente (ruta: /usuario/editar/{id})
     */
    public function editar($id = null) {
        if (empty($id)) {
            redirect('usuario/index');
        }

        $userModel = $this->model('UserModel');
        $data = $userModel->getCatalogs(); // Roles y Estados
        $data['usuario'] = $userModel->getUserById($id);

        if (!$data['usuario']) {
            // Usuario no encontrado
            redirect('usuario/index');
        }

        $this->view('usuario/form_usuario', $data); // Reutilizamos el formulario
    }

    /**
     * Procesa el formulario POST para actualizar un usuario (ruta: /usuario/actualizar/{id})
     */
    public function actualizar($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($id)) {
            redirect('usuario/index');
        }

        $data = [
            'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
            'email' => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            'password' => filter_input(INPUT_POST, 'password', FILTER_DEFAULT), // Contraseña nueva (opcional)
            'id_rol' => filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT),
            'id_estado' => filter_input(INPUT_POST, 'id_estado', FILTER_VALIDATE_INT)
        ];

        $userModel = $this->model('UserModel');
        
        // Lógica de Contraseña: Solo actualizar si se proporciona una nueva y es válida
        if (!empty($data['password']) && strlen($data['password']) >= 6) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Si la contraseña está vacía o es inválida, nos aseguramos de no enviarla al modelo
            unset($data['password']); 
        }
        
        $resultado = $userModel->updateUser($id, $data);

        if ($resultado) {
            redirect('usuario/index');
        } else {
            // Fallo (ej: email duplicado, error de BD)
            redirect('usuario/editar/' . $id);
        }
    }

    /**
     * Desactiva (elimina lógicamente) un usuario (ruta: /usuario/eliminar/{id})
     */
    public function eliminar($id = null) {
        if (empty($id)) {
            redirect('usuario/index');
        }

        // ⚠️ Prevenir que el Administrador se desactive a sí mismo
        if ($id == Session::get('user_id')) {
            // Redirigir o mostrar error: "No puedes eliminar tu propia cuenta"
            redirect('usuario/index'); 
        }

        $userModel = $this->model('UserModel');
        // Llamamos al método seguro que cambia el estado a INACTIVO (ID 2)
        $resultado = $userModel->deactivateUser($id); 

        if ($resultado) {
            redirect('usuario/index');
        } else {
            // Error
            redirect('usuario/index'); 
        }
    }
}