<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ReporteModel;
use App\Services\InventarioService; // Necesario para la métrica ROP

class DashboardController extends Controller {
    // ... (Constructor sin cambios) ...

    public function index() {
        $rol_id = Session::getRoleId();
        $nombre_usuario = Session::get('user_nombre');

        // ... (data array se mantiene) ...

        switch ($rol_id) {
            case 1: // ID 1: Administrador (Carga de Datos de BI)
                $reporteModel = $this->model('ReporteModel');
                // 🟢 LLAMAR AL SERVICE para obtener la lógica ROP
                $inventarioService = $this->service('InventarioService'); 

                // 1. Datos para Gráfico de Ventas
                $data['ventas_semana'] = $reporteModel->getVentasPorDiaSemana();
                
                // 2. Datos para Gráfico de Top Productos
                $data['top_productos'] = $reporteModel->getTopVentasPorProducto(5);
                
                // 3. Métricas clave (Integración ROP)
                // ✅ CORRECTO: El Controller orquesta llamando al Service
                $alertas_activas = $inventarioService->getAlertasROP(); 
                
                $data['metricas'] = [
                    'alertas_rop_activas' => count($alertas_activas),
                    'total_ventas' => '... (otra métrica)', 
                ];
                
                $this->view('dashboard/admin', $data);
                break;
            // ... (restantes casos y default sin cambios) ...
        }
    }

     public function getAlertasJson() {
        header('Content-Type: application/json');
        
        // La lógica de alertas es solo relevante para Admin (1) y Almacenista (3)
        if (Session::getRoleId() != 1 && Session::getRoleId() != 3) {
            echo json_encode(['count' => 0, 'status' => 'no_auth']);
            return;
        }

        $inventarioService = $this->service('InventarioService');
        $alertas = $inventarioService->getAlertasROP();
        
        echo json_encode([
            'count' => count($alertas),
            'status' => 'ok',
            'alertas' => $alertas 
        ]);
    }
}