<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<?php
// Determinar si estamos Creando o Editando
$is_editing = isset($usuario);
$titulo = $is_editing ? 'Editar Usuario: ' . htmlspecialchars($usuario->nombre) : 'Crear Nuevo Usuario';
$action_url = $is_editing ? BASE_URL . 'usuario/actualizar/' . $usuario->id_usuario : BASE_URL . 'usuario/guardar';
?>

<h2><?php echo $titulo; ?></h2>

<form action="<?php echo $action_url; ?>" method="POST" style="max-width: 600px; margin: 20px 0; padding: 20px; border: 1px solid #ccc;">
    
    <label for="nombre">Nombre Completo:</label>
    <input type="text" name="nombre" value="<?php echo $is_editing ? htmlspecialchars($usuario->nombre) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
    
    <label for="email">Correo Electrónico:</label>
    <input type="email" name="email" value="<?php echo $is_editing ? htmlspecialchars($usuario->email) : ''; ?>" required style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <label for="password">Contraseña (Dejar vacío para NO cambiar):</label>
    <input type="password" name="password" <?php echo !$is_editing ? 'required' : ''; ?> placeholder="<?php echo $is_editing ? 'Dejar vacío para no cambiar' : 'Requerido para nuevo usuario'; ?>" style="width: 100%; padding: 8px; margin-bottom: 10px;">

    <label for="id_rol">Rol:</label>
    <select name="id_rol" required style="width: 100%; padding: 8px; margin-bottom: 10px;">
        <?php foreach ($roles as $r): ?>
            <option value="<?php echo $r->id_rol; ?>" 
                    <?php echo ($is_editing && $usuario->id_rol == $r->id_rol) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($r->nombre_rol); ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <label for="id_estado">Estado:</label>
    <select name="id_estado" required style="width: 100%; padding: 8px; margin-bottom: 20px;">
        <?php foreach ($estados as $e): ?>
            <option value="<?php echo $e->id_estado_usuario; ?>" 
                    <?php echo ($is_editing && $usuario->id_estado == $e->id_estado_usuario) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($e->nombre_estado); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" style="padding: 10px 20px; background-color: #3498db; color: white; border: none;">
        <?php echo $is_editing ? 'Guardar Cambios' : 'Registrar Usuario'; ?>
    </button>
</form>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>