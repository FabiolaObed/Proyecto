<?php
namespace App\Models;

use App\Models\DB;
use PDO;

class VentaModel {
    
        
    public function buscarProducto($query) {
        $sql = "SELECT id_producto, nombre_producto, precio_venta, stock_actual 
                FROM productos 
                WHERE nombre_producto ILIKE :query OR codigo_producto = :query_exact";
        
        $stmt = DB::ejecutar($sql, [
            'query' => '%' . $query . '%', 
            'query_exact' => $query
        ]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}