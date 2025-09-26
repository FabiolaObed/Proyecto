<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>
<h2 style="color: #c0392b;">🚨 Alertas de Punto de Reorden (ROP)</h2>
<p>Los siguientes productos han caído al nivel de stock de reorden o por debajo, indicando la necesidad de generar una orden de compra para mantener la operación continua. (Tasa de Consumo * Lead Time + SS).</p>

<?php if (empty($alertas)): ?>
    <div style="padding: 20px; background-color: #2ecc71; color: white; border-radius: 5px;">
        ¡Inventario Óptimo! No hay alertas de stock bajo.
    </div>
<?php else: ?>
    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #34495e; color: white;">
                <th>Producto</th>
                <th>Stock Actual</th>
                <th>Tasa Consumo Diaria (D)</th>
                <th>ROP Calculado</th>
                <th>Diferencia (Faltante)</th>
                <th>Acción Sugerida</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alertas as $alerta): ?>
            <tr style="<?php echo ($alerta->stock_actual <= $alerta->rop_calculado) ? 'background-color: #f7e1e1;' : ''; ?>">
                <td><?php echo htmlspecialchars($alerta->nombre_producto); ?></td>
                <td style="font-weight: bold; color: #c0392b;"><?php echo htmlspecialchars($alerta->stock_actual); ?></td>
                <td><?php echo htmlspecialchars($alerta->tasa_consumo); ?> unidades</td>
                <td><?php echo htmlspecialchars($alerta->rop_calculado); ?> unidades</td>
                <td style="font-weight: bold;"><?php echo htmlspecialchars($alerta->diferencia); ?></td>
                <td><button>Generar Compra</button></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>