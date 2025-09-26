<?php
namespace App\Models;

use App\Models\DB; 
use PDO;

class MovimientoModel {

    /**
     * Obtiene el historial completo de movimientos de inventario.
     * Permite al administrador auditar entradas, salidas (ventas) y ajustes.
     */
    public function getHistorialMovimientos() {
        $sql = "SELECT 
                    m.id_movimiento, 
                    m.fecha_movimiento,
                    m.cantidad, 
                    m.motivo_referencia,
                    p.nombre as nombre_producto, 
                    t.nombre_movimiento as tipo_movimiento,
                    u.nombre as nombre_usuario
                FROM movimientos_inventario m
                JOIN productos p ON m.id_producto = p.id_producto
                JOIN tipos_movimiento t ON m.id_tipo_movimiento = t.id_tipo_movimiento
                JOIN usuarios u ON m.id_usuario = u.id_usuario
                ORDER BY m.fecha_movimiento DESC";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}