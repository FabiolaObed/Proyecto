
<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2>Registro de Entradas de Inventario (Compras)</h2>

<div style="display: flex; gap: 30px;">
    
    <div style="flex: 1; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #f9f9f9;">
        <h3>Registrar Nueva Recepción</h3>
        
        <form action="<?php echo BASE_URL; ?>inventario/procesarEntrada" method="POST">
            
            <label for="id_producto">Producto Recibido:</label>
            <select name="id_producto" required style="width: 100%; padding: 8px; margin-bottom: 15px;">
                <option value="">-- Seleccione un Producto --</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?php echo $p->id_producto; ?>">
                        <?php echo htmlspecialchars($p->nombre); ?> (Stock: <?php echo $p->stock_actual; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="cantidad">Cantidad Recibida:</label>
            <input type="number" name="cantidad" min="1" required style="width: 100%; padding: 8px; margin-bottom: 15px;">
            
            <label for="costo_unitario">Costo Unitario de Compra:</label>
            <input type="number" name="costo_unitario" step="0.01" min="0" required style="width: 100%; padding: 8px; margin-bottom: 20px;">
            
            <button type="submit" style="padding: 10px 20px; background-color: #3498db; color: white; border: none;">
                Registrar Entrada
            </button>
        </form>
    </div>
    
    <div style="flex: 1; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: white;">
        <h3>Últimas 20 Entradas Registradas</h3>
        
        <table style="width: 100%; border-collapse: collapse; font-size: 0.9em;">
            <thead>
                <tr style="background-color: #ecf0f1;">
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Registrado por</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movimientos)): ?>
                    <tr><td colspan="4" style="text-align: center;">No hay movimientos recientes.</td></tr>
                <?php endif; ?>
                <?php foreach ($movimientos as $m): ?>
                    <tr>
                        <td><?php echo date('d/m H:i', strtotime($m->fecha_movimiento)); ?></td>
                        <td><?php echo htmlspecialchars($m->nombre_producto); ?></td>
                        <td style="color: green; font-weight: bold;">+<?php echo htmlspecialchars($m->cantidad); ?></td>
                        <td><?php echo htmlspecialchars($m->nombre_usuario); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>