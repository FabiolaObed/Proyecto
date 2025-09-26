<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\UserModel;

class AuthController extends Controller {

    // Muestra la vista de login (Ruta: /auth/login)
    public function login() {
        // Si el usuario ya está logueado, redirige al dashboard.
        if (Session::isLoggedIn()) {
            redirect('dashboard/index');
        }
        
        // Carga la vista de login: app/views/auth/login.php
        $this->view('auth/login');
    }

    // Procesa el envío del formulario POST (Ruta: /auth/processLogin)
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = filter_input(INPUT_POST, 'password', FILTER_DEFAULT);

            // Validación básica de campos
            if (empty($email) || empty($password)) {
                $data['error'] = 'Debe ingresar ambos campos.';
                $this->view('auth/login', $data);
                return;
            }

            $userModel = $this->model('UserModel');
            $usuario = $userModel->verifyCredentials($email, $password);

            if ($usuario) {
                // Autenticación EXITOSA
                Session::create($usuario);
                
                // Redirigir al controlador que maneja la lógica de roles (Dashboard)
                redirect('dashboard/index');
            } else {
                // Autenticación FALLIDA
                $data['error'] = 'Credenciales incorrectas o usuario inactivo.';
                $this->view('auth/login', $data);
                return;
            }
        }
        // Si alguien intenta acceder por GET, lo redirigimos al login
        redirect('auth/login');
    }

    // Cierra la sesión (Ruta: /auth/logout)
    public function logout() {
        Session::destroy();
        redirect('auth/login');
    }
}