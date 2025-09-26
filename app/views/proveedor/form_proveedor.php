<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<?php
// Determinar si estamos Creando o Editando
$is_editing = isset($proveedor);
$titulo = $is_editing ? 'Editar Proveedor: ' . htmlspecialchars($proveedor->empresa) : 'Registrar Nuevo Proveedor';
$action_url = BASE_URL . 'proveedor/guardar';
?>

<h2><?php echo $titulo; ?></h2>

<form action="<?php echo $action_url; ?>" method="POST" style="max-width: 600px; margin: 20px 0; padding: 20px; border: 1px solid #ccc;">
    
    <?php if ($is_editing): ?>
        <input type="hidden" name="id_proveedor" value="<?php echo htmlspecialchars($proveedor->id_proveedor); ?>">
    <?php endif; ?>
    
    <label for="empresa">Nombre de la Empresa:</label>
    <input type="text" name="empresa" value="<?php echo $is_editing ? htmlspecialchars($proveedor->empresa) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
    
    <label for="nombre_contacto">Nombre del Contacto:</label>
    <input type="text" name="nombre_contacto" value="<?php echo $is_editing ? htmlspecialchars($proveedor->nombre_contacto) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <label for="telefono">Teléfono:</label>
    <input type="text" name="telefono" value="<?php echo $is_editing ? htmlspecialchars($proveedor->telefono) : ''; ?>" style="width: 100%; padding: 8px; margin-bottom: 10px;">
    
    <label for="email">Email:</label>
    <input type="email" name="email" value="<?php echo $is_editing ? htmlspecialchars($proveedor->email) : ''; ?>" style="width: 100%; padding: 8px; margin-bottom: 20px;">

    <button type="submit" style="padding: 10px 20px; background-color: #3498db; color: white; border: none;">
        <?php echo $is_editing ? 'Guardar Cambios' : 'Registrar Proveedor'; ?>
    </button>
</form>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>