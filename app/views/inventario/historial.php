<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2 style="color: #4a69bd;">Historial de Movimientos de Inventario (Trazabilidad)</h2>
<p>Auditoría completa de todas las entradas (compras), salidas (ventas) y ajustes de stock.</p>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9em;">
    <thead>
        <tr style="background-color: #4a69bd; color: white;">
            <th>ID Mov.</th>
            <th>Fecha/Hora</th>
            <th>Producto</th>
            <th>Tipo Movimiento</th>
            <th>Cantidad</th>
            <th>Referencia</th>
            <th>Usuario</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($movimientos)): ?>
            <tr><td colspan="7" style="text-align: center;">No hay movimientos registrados aún.</td></tr>
        <?php endif; ?>
        
        <?php foreach ($movimientos as $m): 
            $es_salida = ($m->tipo_movimiento === 'SALIDA_VENTA');
        ?>
        <tr style="color: <?php echo $es_salida ? '#c0392b' : '#27ae60'; ?>;">
            <td><?php echo htmlspecialchars($m->id_movimiento); ?></td>
            <td><?php echo date('d/m/Y H:i:s', strtotime($m->fecha_movimiento)); ?></td>
            <td><?php echo htmlspecialchars($m->nombre_producto); ?></td>
            <td><?php echo htmlspecialchars($m->tipo_movimiento); ?></td>
            <td style="font-weight: bold;">
                <?php echo $es_salida ? htmlspecialchars($m->cantidad) : '+'.htmlspecialchars($m->cantidad); ?>
            </td>
            <td><?php echo htmlspecialchars($m->motivo_referencia); ?></td>
            <td><?php echo htmlspecialchars($m->nombre_usuario); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>