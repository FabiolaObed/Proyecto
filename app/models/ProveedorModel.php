<?php
namespace App\Models;

use App\Models\DB; 
use PDO;

class ProveedorModel {

    /**
     * Obtiene la lista completa de proveedores.
     */
    public function getAllProveedores() {
        $sql = "SELECT id_proveedor, empresa, nombre_contacto, telefono, email 
                FROM proveedores 
                ORDER BY empresa ASC";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Registra un nuevo proveedor.
     */
    public function createProveedor($data) {
        $sql = "INSERT INTO proveedores (empresa, nombre_contacto, telefono, email) 
                VALUES (:empresa, :nombre_contacto, :telefono, :email) 
                RETURNING id_proveedor"; 
        
        try {
            $stmt = DB::ejecutar($sql, $data);
            return $stmt->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Error al crear proveedor: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene un proveedor por su ID.
     */
    public function getProveedorById($id) {
        $sql = "SELECT id_proveedor, empresa, nombre_contacto, telefono, email 
                FROM proveedores 
                WHERE id_proveedor = :id";
        $stmt = DB::ejecutar($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Actualiza un proveedor.
     */
    public function updateProveedor($id, $data) {
        $sql = "UPDATE proveedores SET 
                    empresa = :empresa, 
                    nombre_contacto = :nombre_contacto, 
                    telefono = :telefono, 
                    email = :email
                WHERE id_proveedor = :id";
        
        $params = array_merge($data, ['id' => $id]);
        
        try {
            DB::ejecutar($sql, $params);
            return true;
        } catch (\PDOException $e) {
            error_log("Error al actualizar proveedor ID {$id}: " . $e->getMessage());
            return false;
        }
    }
}