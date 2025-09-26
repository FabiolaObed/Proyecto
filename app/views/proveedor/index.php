<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2>Gestión de Proveedores 🚛</h2>
<a href="<?php echo BASE_URL; ?>proveedor/crear"><button>+ Registrar Proveedor</button></a>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f1f1f1;">
            <th>ID</th>
            <th>Empresa</th>
            <th>Contacto</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($proveedores as $p): ?>
        <tr>
            <td><?php echo htmlspecialchars($p->id_proveedor); ?></td>
            <td style="font-weight: bold;"><?php echo htmlspecialchars($p->empresa); ?></td>
            <td><?php echo htmlspecialchars($p->nombre_contacto); ?></td>
            <td><?php echo htmlspecialchars($p->telefono); ?></td>
            <td><?php echo htmlspecialchars($p->email); ?></td>
            <td>
                <a href="<?php echo BASE_URL; ?>proveedor/editar/<?php echo $p->id_proveedor; ?>">Editar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>