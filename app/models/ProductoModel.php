<?php
namespace App\Models;

use App\Models\DB;
use PDO;

class ProductoModel {
    
    

 public function getAllProducts() {
    $sql = "SELECT 
                p.id_producto, 
                p.nombre, /* <-- Usar 'nombre' de la tabla 'productos' */
                p.stock_actual,
                p.precio_venta,
                c.nombre_categoria, 
                u.nombre_unidad /* <-- Usar 'nombre_unidad' de la tabla 'unidades_medida' */
            FROM productos p
            JOIN categorias c ON p.id_categoria = c.id_categoria
            JOIN unidades_medida u ON p.id_unidad_medida = u.id_unidad_medida
            ORDER BY p.nombre ASC";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
  
    public function getCatalogs() {
        $categorias = DB::ejecutar("SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC")->fetchAll(PDO::FETCH_OBJ);
        $unidades = DB::ejecutar("SELECT id_unidad_medida, nombre_unidad FROM unidades_medida ORDER BY nombre_unidad ASC")->fetchAll(PDO::FETCH_OBJ);
        $estados = DB::ejecutar("SELECT id_estado_producto, nombre_estado FROM estados_producto ORDER BY nombre_estado ASC")->fetchAll(PDO::FETCH_OBJ);
        
        return [
            'categorias' => $categorias,
            'unidades' => $unidades,
            'estados' => $estados
        ];
    }
    
    
    public function createProduct($data) {
        $sql = "INSERT INTO productos (nombre, precio_venta, costo_promedio, stock_actual, 
                                     stock_minimo, id_categoria, id_unidad_medida, id_estado) 
                VALUES (:nombre, :precio_venta, :costo_promedio, :stock_actual, 
                        :stock_minimo, :id_categoria, :id_unidad_medida, :id_estado) 
                RETURNING id_producto"; // Retorna el ID insertado
        
        try {
            $stmt = DB::ejecutar($sql, $data);
            return $stmt->fetch(PDO::FETCH_COLUMN);
        } catch (\PDOException $e) {
            error_log("Error al crear producto: " . $e->getMessage());
            return false;
        }
    }
    
    public function getProductById($id) {
        $sql = "SELECT * FROM productos WHERE id_producto = :id";
        $stmt = DB::ejecutar($sql, ['id' => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    
    public function updateProduct($id, $data) {
        $sql = "UPDATE productos SET 
                    nombre = :nombre, 
                    precio_venta = :precio_venta, 
                    costo_promedio = :costo_promedio, 
                    stock_minimo = :stock_minimo, 
                    id_categoria = :id_categoria, 
                    id_unidad_medida = :id_unidad_medida, 
                    id_estado = :id_estado
                WHERE id_producto = :id";
        
        $params = array_merge($data, ['id' => $id]);
        
        try {
            DB::ejecutar($sql, $params);
            return true;
        } catch (\PDOException $e) {
            error_log("Error al actualizar producto ID {$id}: " . $e->getMessage());
            return false;
        }
    }

    
    public function deleteProduct($id) {
        
        $sql = "DELETE FROM productos WHERE id_producto = :id";

        try {
            DB::ejecutar($sql, ['id' => $id]);
            return true;
        } catch (\PDOException $e) {
            // Este error puede ocurrir si hay ventas o movimientos ligados al producto.
            error_log("Error al eliminar producto ID {$id}. Dependencias de FK: " . $e->getMessage());
            return false;
        }
    }
}
