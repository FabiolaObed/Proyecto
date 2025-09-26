<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2>Gestión de Productos</h2>
<a href="<?php echo BASE_URL; ?>inventario/crear"><button>+ Agregar Producto</button></a>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f1f1f1;">
            <th>ID</th>
            <th>Nombre</th>
            <th>Stock</th>
            <th>P. Venta</th>
            <th>Categoría</th>
            <th>Unidad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?php echo htmlspecialchars($p->id_producto); ?></td>
            <td><?php echo htmlspecialchars($p->nombre); ?></td>
            <td style="font-weight: bold; color: <?php echo ($p->stock_actual < 10 ? 'red' : 'green'); ?>"><?php echo htmlspecialchars($p->stock_actual); ?></td>
            <td>$<?php echo number_format($p->precio_venta, 2); ?></td>
            <td><?php echo htmlspecialchars($p->nombre_categoria); ?></td>
            <td><?php echo htmlspecialchars($p->nombre_unidad); ?></td>
            <td>
                <a href="<?php echo BASE_URL; ?>inventario/editar/<?php echo $p->id_producto; ?>">Editar</a> | 
                <a href="<?php echo BASE_URL; ?>inventario/eliminar/<?php echo $p->id_producto; ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>