<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\VentaModel;
use App\Services\VentaService; // Importamos la nueva capa de Servicios

class VentaController extends Controller {

    public function __construct() {
        // Asegura que solo usuarios autenticados puedan acceder
        $this->checkAuth();
        // Restricción por Rol: Solo Admin (1) y Vendedor (2) pueden acceder al POS
        if (Session::getRoleId() != 1 && Session::getRoleId() != 2) {
            redirect('dashboard/index');
        }
    }
    
    /**
     * Muestra la interfaz del Punto de Venta (POS)
     * (ruta: /venta/pos)
     */
    public function pos() {
        // En un POS moderno, esta vista debe ser mayormente HTML/JS para la interfaz
        $this->view('ventas/pos');
    }

    /**
     * Endpoint para la búsqueda de productos vía AJAX (dentro del POS)
     * (ruta: /venta/buscar_producto)
     */
    public function buscarProducto() {
        header('Content-Type: application/json');
        
        $query = filter_input(INPUT_POST, 'query', FILTER_SANITIZE_STRING);
        
        if (empty($query)) {
            echo json_encode([]);
            return;
        }
        
        // ✅ CORRECCIÓN: Se usa el MODELO para buscar/consultar datos.
        $ventaModel = $this->model('VentaModel');
        $productos = $ventaModel->buscarProducto($query);
        
        echo json_encode($productos);
    }


    /**
     * Procesa el carrito de compras y registra la venta completa (vía AJAX/POST)
     * (ruta: /venta/procesar_venta)
     */
    public function procesar_venta() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            return;
        }

        // Obtener datos del cuerpo JSON
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['items']) || !isset($data['total'])) {
             echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
             return;
        }
        
        $id_usuario = Session::get('user_id');
        $items = $data['items'];
        $total_venta = $data['total'];

        // 🟢 CORRECCIÓN CRÍTICA: Llama al SERVICIO para ejecutar la lógica transaccional
        $ventaService = $this->service('VentaService');
        $resultado = $ventaService->registrarVenta($id_usuario, $items, $total_venta);

        if ($resultado) {
            echo json_encode(['success' => true, 'message' => 'Venta registrada con éxito.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al procesar la venta. Transacción revertida.']);
        }
    }
}