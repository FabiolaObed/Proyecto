<?php
namespace App\Models;

use App\Models\DB;
use PDO;

class CompraModel {
    
    /**
     * Procesa una transacción de entrada de inventario (compra).
     * Esto incluye: actualizar stock y registrar movimiento.
     * @param int $id_producto ID del producto que ingresa.
     * @param int $cantidad Cantidad comprada.
     * @param float $costo Costo unitario de la compra.
     * @param int $id_usuario ID del usuario que registra la entrada (Almacenista).
     * @return bool Éxito o fracaso de la transacción.
     */
    public function registrarEntrada($id_producto, $cantidad, $costo, $id_usuario) {
        $pdo = DB::conectar();
        
        try {
            // 1. Iniciar la Transacción
            $pdo->beginTransaction(); 
            
            // 2. Registrar el movimiento de inventario (ENTRADA)
            // ASUMIMOS: id_tipo_movimiento = 1 es ENTRADA/COMPRA
            $sql_movimiento = "INSERT INTO movimientos_inventario (id_producto, id_tipo_movimiento, cantidad, id_usuario, fecha_movimiento)
                               VALUES (:id_producto, 1, :cantidad, :id_usuario, NOW())
                               RETURNING id_movimiento"; 
            $stmt_mov = $pdo->prepare($sql_movimiento);
            $stmt_mov->execute([
                'id_producto' => $id_producto,
                'cantidad' => $cantidad, // Cantidad positiva para indicar entrada
                'id_usuario' => $id_usuario,
            ]);
            // El ID del movimiento se guarda por si es necesario para una tabla 'compras' futura.
            // $id_movimiento = $stmt_mov->fetchColumn(); 

            // 3. Actualizar el stock actual y el costo promedio del producto
            // En un sistema real, aquí se recalcula el costo promedio ponderado. 
            // Por simplicidad, aquí solo actualizamos stock.
            $sql_stock = "UPDATE productos 
                          SET stock_actual = stock_actual + :cantidad
                          WHERE id_producto = :id_producto";
            $stmt_stock = $pdo->prepare($sql_stock);
            $stmt_stock->execute([
                'cantidad' => $cantidad,
                'id_producto' => $id_producto,
            ]);
            
            // 4. Confirmar la Transacción
            $pdo->commit();
            return true;
            
        } catch (\PDOException $e) {
            // Si algo falla, deshacer todos los cambios
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error al registrar la entrada de compra: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene una lista de los movimientos de entrada recientes para revisión.
     */
    public function getEntradasRecientes() {
        $sql = "SELECT 
                    m.fecha_movimiento, 
                    p.nombre as nombre_producto, 
                    m.cantidad, 
                    u.nombre as nombre_usuario
                FROM movimientos_inventario m
                JOIN productos p ON m.id_producto = p.id_producto
                JOIN usuarios u ON m.id_usuario = u.id_usuario
                WHERE m.id_tipo_movimiento = 1 -- ID 1 = ENTRADA
                ORDER BY m.fecha_movimiento DESC 
                LIMIT 20";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}