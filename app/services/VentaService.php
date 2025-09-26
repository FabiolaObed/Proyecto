<?php
namespace App\Services;

use App\Models\DB;
use PDO;

class VentaService {
    
    /**
     * Procesa una transacción de venta de forma atómica.
     * Mueve toda la lógica transaccional del Modelo a esta capa de Servicio.
     * @param int $id_usuario ID del vendedor (de la sesión)
     * @param array $items Productos vendidos (id_producto, cantidad, precio_unitario, subtotal)
     * @param float $total_venta Total de la transacción
     * @return bool Éxito o fracaso de la transacción.
     */
    public function registrarVenta($id_usuario, $items, $total_venta) {
        $pdo = DB::conectar();
        
        try {
            // 1. Iniciar la Transacción (Atomicidad: todo o nada)
            $pdo->beginTransaction(); 
            
            // 2. Insertar en la tabla 'ventas' (PostgreSQL: RETURNING id_venta)
            $sql_venta = "INSERT INTO ventas (id_usuario, fecha_venta, total, id_tipo_pago) 
                          VALUES (:id_usuario, NOW(), :total_venta, 1) 
                          RETURNING id_venta"; 
            
            $stmt = $pdo->prepare($sql_venta);
            $stmt->execute([
                'id_usuario' => $id_usuario,
                'total_venta' => $total_venta,
            ]);
            $id_venta = $stmt->fetchColumn(); 
            
            // 3. Recorrer los ítems: Detalle, Movimiento y Stock
            foreach ($items as $item) {
                // 3a. Insertar en 'detalle_venta'
                $sql_detalle = "INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario, descuento) 
                                VALUES (:id_venta, :id_producto, :cantidad, :precio, :descuento)";
                $stmt_detalle = $pdo->prepare($sql_detalle);
                $stmt_detalle->execute([
                    'id_venta' => $id_venta,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio' => $item['precio_unitario'],
                    'descuento' => $item['descuento'] ?? 0.00,
                ]);

                // 3b. Crear registro en 'movimientos_inventario' (SALIDA/CONSUMO)
                // Usamos la tabla de movimientos para que el ROP pueda leer el consumo.
                // ASUMIMOS: id_tipo_movimiento = 2 es SALIDA/CONSUMO
                $sql_movimiento = "INSERT INTO movimientos_inventario (id_producto, id_tipo_movimiento, cantidad, id_usuario, fecha_movimiento, motivo_referencia)
                                   VALUES (:id_producto, 2, :cantidad_salida, :id_usuario, NOW(), 'Venta ID ' || :id_venta)";
                $stmt_mov = $pdo->prepare($sql_movimiento);
                $stmt_mov->execute([
                    'id_producto' => $item['id_producto'],
                    'cantidad_salida' => $item['cantidad'] * -1, // Salida: Cantidad negativa
                    'id_usuario' => $id_usuario,
                    'id_venta' => $id_venta,
                ]);

                // 3c. Actualizar el stock actual del producto (PostgreSQL)
                $sql_stock = "UPDATE productos SET stock_actual = stock_actual - :cantidad WHERE id_producto = :id_producto";
                $stmt_stock = $pdo->prepare($sql_stock);
                $stmt_stock->execute([
                    'cantidad' => $item['cantidad'],
                    'id_producto' => $item['id_producto'],
                ]);
            }

            // 4. Confirmar la Transacción
            $pdo->commit();
            return true;
            
        } catch (\PDOException $e) {
            // Si algo falla, deshacer todos los cambios
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error al registrar la venta: " . $e->getMessage());
            return false;
        }
    }
}