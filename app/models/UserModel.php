<?php
namespace App\Models;

use App\Models\DB; 
use PDO;

class UserModel {

    /**
     * Verifica las credenciales y el estado del usuario contra PostgreSQL.
     * Este método incluye la lógica de password_verify y manejo de tokens.
     */
    public function verifyCredentials($email, $password) {
        // Asume que la lógica de verificación de tokens y hash ya está integrada.
        $sql = "SELECT u.id_usuario, u.nombre, u.password_hash, u.id_rol, u.id_estado, r.nombre_rol
                FROM usuarios u
                JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.email = :email AND u.id_estado = 1"; // id_estado 1 = activo

        try {
            $stmt = DB::ejecutar($sql, ['email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$usuario || !password_verify($password, $usuario->password_hash)) {
                return false; 
            }

            // LÓGICA DE TOKEN DE PERSISTENCIA (Para el Session::create en AuthController)
            $nuevo_token = bin2hex(random_bytes(64));
            $this->updateAuthToken($nuevo_token, $usuario->id_usuario);
            $usuario->auth_token = $nuevo_token; 
            
            return $usuario;

        } catch (\PDOException $e) {
            error_log("Error en autenticación: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza el token de sesión en la base de datos (parte del control de seguridad).
     */
    private function updateAuthToken($token_nuevo, $id_usuario) {
        $sql = "UPDATE usuarios SET token_sesion = :token WHERE id_usuario = :id";
        DB::ejecutar($sql, ['token' => $token_nuevo, 'id' => $id_usuario]);
    }


    // =======================================================
    // CRUD BÁSICO
    // =======================================================

    /**
     * Obtiene la lista completa de usuarios con sus roles y estados.
     */
    public function getAllUsers() {
        $sql = "SELECT 
                    u.id_usuario, u.nombre, u.email, 
                    r.nombre_rol, 
                    e.nombre_estado
                FROM usuarios u
                JOIN roles r ON u.id_rol = r.id_rol
                JOIN estados_usuario e ON u.id_estado = e.id_estado_usuario
                ORDER BY u.id_usuario ASC";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Obtiene listas de Roles y Estados para los formularios.
     */
    public function getCatalogs() {
        $roles = DB::ejecutar("SELECT id_rol, nombre_rol FROM roles ORDER BY id_rol ASC")->fetchAll(PDO::FETCH_OBJ);
        $estados = DB::ejecutar("SELECT id_estado_usuario, nombre_estado FROM estados_usuario ORDER BY id_estado_usuario ASC")->fetchAll(PDO::FETCH_OBJ);
        
        return [
            'roles' => $roles,
            'estados' => $estados
        ];
    }
    
    /**
     * Registra un nuevo usuario con hash de contraseña.
     */
    public function createUser($data) {
        // Usamos password_hash() para seguridad
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nombre, email, password_hash, id_rol, id_estado) 
                VALUES (:nombre, :email, :password_hash, :id_rol, :id_estado) 
                RETURNING id_usuario"; 
        
        $params = [
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'password_hash' => $hashed_password,
            'id_rol' => $data['id_rol'],
            'id_estado' => $data['id_estado'] ?? 1 // 1=Activo
        ];
        
        try {
            $stmt = DB::ejecutar($sql, $params);
            return $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            return false;
        }
    }
    
    // =======================================================
    // CRUD: EDICIÓN Y ELIMINACIÓN
    // =======================================================

    /**
     * Obtiene un solo usuario por su ID para edición.
     */
    public function getUserById($id) {
        $sql = "SELECT id_usuario, nombre, email, id_rol, id_estado, password_hash 
                FROM usuarios 
                WHERE id_usuario = :id";
        $stmt = DB::ejecutar($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Actualiza la información de un usuario existente.
     */
    public function updateUser($id, $data) {
        $sql = "UPDATE usuarios SET 
                    nombre = :nombre, 
                    email = :email, 
                    id_rol = :id_rol, 
                    id_estado = :id_estado
                    " . (isset($data['password_hash']) ? ", password_hash = :password_hash" : "") . "
                WHERE id_usuario = :id";
        
        $params = [
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'id_rol' => $data['id_rol'],
            'id_estado' => $data['id_estado'],
            'id' => $id
        ];
        
        // Agregar hash de contraseña a los parámetros si se proporcionó
        if (isset($data['password_hash'])) {
            $params['password_hash'] = $data['password_hash'];
        }

        try {
            DB::ejecutar($sql, $params);
            return true;
        } catch (\PDOException $e) {
            error_log("Error al actualizar usuario ID {$id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Desactiva (elimina lógicamente) un usuario cambiando su estado a INACTIVO (ID 2).
     */
    public function deactivateUser($id) {
        $sql = "UPDATE usuarios SET id_estado = 2 WHERE id_usuario = :id";

        try {
            DB::ejecutar($sql, ['id' => $id]);
            return true;
        } catch (\PDOException $e) {
            error_log("Error al desactivar usuario ID {$id}: " . $e->getMessage());
            return false;
        }
    }
}