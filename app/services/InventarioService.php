<?php
namespace App\Services;

use App\Models\DB; // Todavía necesitamos el acceso a DB para el cálculo
use PDO;

class InventarioService {

    /**
     * Lógica ROP: Calcula la tasa de consumo promedio (D) de un producto.
     * Mueve la lógica pura de ProductoModel a Service.
     */
    private function calcularTasaConsumo($id_producto, $dias_analisis = 30) {
        // Obtenemos la cantidad total consumida (salidas) en los últimos $dias_analisis.
        $sql = "SELECT SUM(cantidad) as consumo_total
                FROM movimientos_inventario
                WHERE id_producto = :id_producto
                AND id_tipo_movimiento = 2 
                AND fecha >= NOW() - INTERVAL '30 days'"; // Sintaxis corregida para PostgreSQL

        $stmt = DB::ejecutar($sql, [
            'id_producto' => $id_producto,
        ]);
        
        $resultado = $stmt->fetch(PDO::FETCH_OBJ);
        
        if ($resultado && $resultado->consumo_total > 0) {
            return (float) $resultado->consumo_total / $dias_analisis;
        }
        
        return 0.0;
    }

    /**
     * Lógica ROP: Obtiene todos los productos que están por debajo de su ROP.
     * Ahora llama a los Modelos/Repositories para obtener datos puros.
     */
    public function getAlertasROP() {
        // NOTA: Para ser purista, aquí deberías instanciar ProductoModel, 
        // pero por la simplicidad del PHP puro, consultamos la BD directamente.
        
        $productos_alerta = [];
        
        // Obtener todos los productos necesarios para el cálculo
        $sql_productos = "SELECT 
                            p.id_producto, 
                            p.nombre, 
                            p.stock_actual,
                            p.stock_minimo -- Usamos stock_minimo como Stock de Seguridad (SS)
                          FROM productos p";

        $stmt = DB::ejecutar($sql_productos);
        $productos = $stmt->fetchAll(PDO::FETCH_OBJ);

        // Valor fijo, en un sistema real sería configurable o por proveedor.
        $LEAD_TIME = 5; // 5 días

        foreach ($productos as $producto) {
            $D = $this->calcularTasaConsumo($producto->id_producto);
            
            $SS = $producto->stock_minimo ?? 0;
            
            // CÁLCULO DEL ROP: ROP = (D * LT) + SS
            $ROP = ($D * $LEAD_TIME) + $SS;
            
            if ($producto->stock_actual <= $ROP) {
                $producto->tasa_consumo = round($D, 2);
                $producto->rop_calculado = round($ROP, 2);
                $producto->diferencia = round($ROP - $producto->stock_actual, 2);
                $productos_alerta[] = $producto;
            }
        }

        return $productos_alerta;
    }
}