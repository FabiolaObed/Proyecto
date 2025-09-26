<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2 style="color: #2980b9;">Cierre de Caja Diario</h2>
<p>Verifique las transacciones registradas antes de proceder al cierre y entrega de efectivo.</p>

<div style="background-color: #ecf0f1; padding: 20px; border-radius: 5px;">
    <h3>Resumen de la Jornada - Vendedor: <?php echo htmlspecialchars(App\Core\Session::get('user_nombre')); ?></h3>
    <p>Fecha: <?php echo date('d/m/Y'); ?></p>
    
    <table style="width: 100%; margin-top: 15px;">
        <tr>
            <td style="font-weight: bold;">Transacciones Registradas:</td>
            <td>5</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Total en Ventas (Efectivo y Tarjeta):</td>
            <td style="font-size: 1.2em; color: #27ae60;">$250.75</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Efectivo Esperado en Caja:</td>
            <td style="font-size: 1.2em; color: #f39c12;">$200.00</td>
        </tr>
    </table>
    
    <button style="margin-top: 20px; background-color: #c0392b; color: white; padding: 10px 15px;">
        Finalizar Cierre y Generar Reporte Z
    </button>
</div>


<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>