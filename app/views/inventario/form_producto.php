<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<?php
// Determinar si estamos Creando o Editando
$is_editing = isset($producto);
$titulo = $is_editing ? 'Editar Producto: ' . htmlspecialchars($producto->nombre) : 'Crear Nuevo Producto';
$action_url = $is_editing ? BASE_URL . 'inventario/actualizar/' . $producto->id_producto : BASE_URL . 'inventario/guardar';
?>

<h2><?php echo $titulo; ?></h2>

<form action="<?php echo $action_url; ?>" method="POST" style="max-width: 600px; margin: 20px 0; padding: 20px; border: 1px solid #ccc;">
    
    <label for="nombre">Nombre del Producto:</label>
    <input type="text" name="nombre" value="<?php echo $is_editing ? htmlspecialchars($producto->nombre) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
    
    <label for="precio_venta">Precio Venta:</label>
    <input type="number" name="precio_venta" step="0.01" value="<?php echo $is_editing ? htmlspecialchars($producto->precio_venta) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <label for="costo_promedio">Costo Promedio:</label>
    <input type="number" name="costo_promedio" step="0.01" value="<?php echo $is_editing ? htmlspecialchars($producto->costo_promedio) : ''; ?>" style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <?php if ($is_editing): ?>
        <label>Stock Actual (Solo Lectura):</label>
        <input type="number" value="<?php echo htmlspecialchars($producto->stock_actual); ?>" disabled style="width: 100%; padding: 8px; margin-bottom: 10px; background-color: #f0f0f0;">
    <?php endif; ?>
    
    <label for="stock_minimo">Stock Mínimo (ROP):</label>
    <input type="number" name="stock_minimo" value="<?php echo $is_editing ? htmlspecialchars($producto->stock_minimo) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <label for="id_categoria">Categoría:</label>
    <select name="id_categoria" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
        <?php foreach ($categorias as $c): ?>
            <option value="<?php echo $c->id_categoria; ?>" 
                    <?php echo ($is_editing && $producto->id_categoria == $c->id_categoria) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c->nombre_categoria); ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <label for="id_estado">Estado:</label>
    <select name="id_estado" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
        <?php foreach ($estados as $e): ?>
            <option value="<?php echo $e->id_estado_producto; ?>" 
                    <?php echo ($is_editing && $producto->id_estado == $e->id_estado_producto) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($e->nombre_estado); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" style="padding: 10px 20px; background-color: #3498db; color: white; border: none;">
        <?php echo $is_editing ? 'Guardar Cambios' : 'Crear Producto'; ?>
    </button>
</form>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const stock = document.querySelector('input[name="stock_actual"]').value;
        const precio = document.querySelector('input[name="precio_venta"]').value;
        
        if (stock < 0 || precio <= 0) {
            e.preventDefault();
            alert('El Stock inicial debe ser positivo y el Precio de Venta mayor a cero.');
        }
    });
</script>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>