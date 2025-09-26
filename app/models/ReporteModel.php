<?php
namespace App\Models;

use App\Models\DB;
use PDO;

class ReporteModel {

    /**
     * Obtiene el total de ventas y el margen bruto por día de la última semana.
     * Utiliza datos de VENTAS y DETALLE_VENTA.
     */
    public function getVentasPorDiaSemana() {
        // En una implementación real, uniríamos productos para obtener el costo,
        // pero por simplicidad, solo sumaremos el total de ventas.
        $sql = "SELECT 
                    TO_CHAR(fecha_venta, 'Dy') as dia,
                    CAST(SUM(total) AS NUMERIC(10, 2)) as ventas_total
                FROM ventas
                WHERE fecha_venta >= NOW() - INTERVAL '7 days'
                GROUP BY 1
                ORDER BY MIN(fecha_venta) ASC";
        
        $stmt = DB::ejecutar($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Identifica el top N de productos más vendidos en el último mes.
     */
    public function getTopVentasPorProducto($limit = 5) {
        $sql = "SELECT 
                    p.nombre as producto, 
                    SUM(dv.cantidad) as cantidad_vendida
                FROM detalle_venta dv
                JOIN ventas v ON dv.id_venta = v.id_venta
                JOIN productos p ON dv.id_producto = p.id_producto
                WHERE v.fecha_venta >= NOW() - INTERVAL '30 days'
                GROUP BY 1
                ORDER BY cantidad_vendida DESC
                LIMIT :limit";
        
        $stmt = DB::ejecutar($sql, ['limit' => $limit]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    
}