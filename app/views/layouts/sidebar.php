<?php
use App\Core\Session;

$rol_id = Session::getRoleId();
?>
<div class="sidebar">
    <h2>Menú Principal</h2>
    <p>Bienvenido, <?php echo htmlspecialchars(Session::get('user_nombre')); ?></p>
    
    <hr style="border-color: #34495e;">

    <a href="<?php echo BASE_URL; ?>dashboard/index">Inicio / Dashboard</a>
    <a href="<?php echo BASE_URL; ?>auth/logout">Cerrar Sesión</a>

    <?php if ($rol_id == 1): // Administrador ?>
        <h3>Módulo Admin</h3>
        <a href="<?php echo BASE_URL; ?>inventario/productos">Gestión de Productos</a>
        <a href="<?php echo BASE_URL; ?>cierre/reportes">Reportes Financieros</a>
        <a href="<?php echo BASE_URL; ?>usuarios/index">Usuarios y Roles</a>
    <?php endif; ?>

    <?php if ($rol_id == 2 || $rol_id == 1): // Vendedor o Admin ?>
        <h3>Módulo Ventas</h3>
        <a href="<?php echo BASE_URL; ?>venta/pos">Punto de Venta (POS)</a>
        <a href="<?php echo BASE_URL; ?>cierre/caja">Cierre de Caja Diario</a>
    <?php endif; ?>

    <?php if ($rol_id == 3 || $rol_id == 1): // Almacenista o Admin ?>
        <h3>Módulo Inventario</h3>
        <a href="<?php echo BASE_URL; ?>inventario/entradas">Entradas/Compras</a>
        <!-- Agregamos el span para el badge -->
        <a href="<?php echo BASE_URL; ?>inventario/alertas_rop">
            Alertas ROP 
            <span id="rop-badge" class="badge"></span>
        </a>
    <?php endif; ?>
    
</div>