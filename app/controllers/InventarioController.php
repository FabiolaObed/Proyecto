<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class InventarioController extends Controller {

    public function __construct() {
        $this->checkAuth();
        // Restricción para la gestión completa (CRUD): Solo Admin (1) y Almacenista (3)
        // Nota: El Almacenista puede requerir permisos limitados en la práctica.
        if (Session::getRoleId() != 1 && Session::getRoleId() != 3) {
            redirect('dashboard/index'); 
        }
    }
    
   
    public function productos() {
        $productoModel = $this->model('ProductoModel');
        $data['productos'] = $productoModel->getAllProducts();

        $this->view('inventario/index', $data); // Listado principal
    }

    
    public function crear() {
        $productoModel = $this->model('ProductoModel');
        // Obtiene catálogos para los <select>
        $data = $productoModel->getCatalogs(); 
        
        $this->view('inventario/form_producto', $data);
    }
    
    
    public function guardar() {
   
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('inventario/crear');
    }

    
    $data = [
        'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
        'precio_venta' => filter_input(INPUT_POST, 'precio_venta', FILTER_VALIDATE_FLOAT),
        'costo_promedio' => filter_input(INPUT_POST, 'costo_promedio', FILTER_VALIDATE_FLOAT),
        'stock_actual' => filter_input(INPUT_POST, 'stock_actual', FILTER_VALIDATE_INT),
        'stock_minimo' => filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT),
        'id_categoria' => filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT),
        'id_unidad_medida' => filter_input(INPUT_POST, 'id_unidad_medida', FILTER_VALIDATE_INT),
        'id_estado' => filter_input(INPUT_POST, 'id_estado', FILTER_VALIDATE_INT) ?? 1, 
    ];

    $productoModel = $this->model('ProductoModel');
    $id_nuevo = $productoModel->createProduct($data);


    if ($id_nuevo) {
    
        redirect('inventario/productos');
    } else {
        
        redirect('inventario/crear'); 
    }
}
    
   
    public function editar($id = null) {
        if (empty($id)) {
            redirect('inventario/productos');
        }

        $productoModel = $this->model('ProductoModel');
        $data = $productoModel->getCatalogs(); // Obtiene listas de categorías, unidades, estados
        $data['producto'] = $productoModel->getProductById($id);

        if (!$data['producto']) {
            // Producto no existe
            redirect('inventario/productos');
        }

        $this->view('inventario/form_producto', $data); 
    }

    
    public function actualizar($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($id)) {
            redirect('inventario/productos');
        }

        $data = [
            'nombre' => filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING),
            'precio_venta' => filter_input(INPUT_POST, 'precio_venta', FILTER_VALIDATE_FLOAT),
            'costo_promedio' => filter_input(INPUT_POST, 'costo_promedio', FILTER_VALIDATE_FLOAT),
            'stock_minimo' => filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT),
            'id_categoria' => filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT),
            'id_unidad_medida' => filter_input(INPUT_POST, 'id_unidad_medida', FILTER_VALIDATE_INT),
            'id_estado' => filter_input(INPUT_POST, 'id_estado', FILTER_VALIDATE_INT)
        ];

        $productoModel = $this->model('ProductoModel');
        $resultado = $productoModel->updateProduct($id, $data);

        if ($resultado) {
            redirect('inventario/productos');
        } else {
            // Fallo: Redirigir a la edición con el ID
            redirect('inventario/editar/' . $id);
        }
    }

   
    public function eliminar($id = null) {
        if (empty($id)) {
            redirect('inventario/productos');
        }

        $productoModel = $this->model('ProductoModel');
        $resultado = $productoModel->deleteProduct($id);

        if ($resultado) {
            // Éxito
            redirect('inventario/productos');
        } else {
            // Fallo (posiblemente por llaves foráneas ligadas a ventas)
            // Aquí se debería notificar el error de dependencia al usuario.
            redirect('inventario/productos'); 
        }
    }
    
   
     public function alertas_rop() {
         // Restricción de rol ya está en el constructor.
        
        // 💡 CAMBIO: Llamamos al SERVICE en lugar del MODELO
        $inventarioService = $this->service('InventarioService'); 
        $data['alertas'] = $inventarioService->getAlertasROP();

        $this->view('inventario/alertas_rop', $data);
    }
        // =======================================================
    // IV. GESTIÓN DE ENTRADAS (COMPRAS)
    // =======================================================

    /**
     * Muestra la interfaz para registrar una nueva entrada de productos y la lista de movimientos recientes.
     * (ruta: /inventario/entradas)
     */
    public function entradas() {
        // Restricción: Solo Admin (1) y Almacenista (3)
        if (Session::getRoleId() != 1 && Session::getRoleId() != 3) {
            redirect('dashboard/index'); 
        }

        $productoModel = $this->model('ProductoModel');
        $compraModel = $this->model('CompraModel');

        // Necesitamos la lista de todos los productos para el <select> del formulario
        $data['productos'] = $productoModel->getAllProducts();
        $data['movimientos'] = $compraModel->getEntradasRecientes();

        $this->view('inventario/entradas', $data);
    }

    /**
     * Procesa el formulario POST para registrar la entrada de productos.
     * (ruta: /inventario/procesarEntrada)
     */
    public function procesarEntrada() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('inventario/entradas');
        }

        // 1. Sanitización y Validación
        $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        $costo_unitario = filter_input(INPUT_POST, 'costo_unitario', FILTER_VALIDATE_FLOAT);
        $id_usuario = Session::get('user_id');

        if (!$id_producto || $cantidad <= 0 || $costo_unitario < 0) {
            // Error de validación: Recargar la página de entradas
            redirect('inventario/entradas'); 
        }

        // 2. Procesamiento
        $compraModel = $this->model('CompraModel');
        $resultado = $compraModel->registrarEntrada($id_producto, $cantidad, $costo_unitario, $id_usuario);

        if ($resultado) {
            // Éxito
            redirect('inventario/entradas');
        } else {
            // Fallo de la transacción
            // Aquí se debería mostrar un mensaje de error al usuario.
            redirect('inventario/entradas'); 
        }
    }

     // =======================================================
    // V. TRAZABILIDAD Y AUDITORÍA
    // =======================================================

    public function historial() {
        // Restricción: Solo Admin (1) y Almacenista (3) deben ver la trazabilidad.
        if (Session::getRoleId() != 1 && Session::getRoleId() != 3) {
            redirect('dashboard/index'); 
        }

        $movimientoModel = $this->model('MovimientoModel');
        $data['movimientos'] = $movimientoModel->getHistorialMovimientos();

        $this->view('inventario/historial', $data);
    }
}
