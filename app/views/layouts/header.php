<?php 
use App\Core\Session; 
// Nota: ROOT_PATH está definido en config/config.php

// ⚠️ Asegúrate de que este archivo no tenga código PHP externo 
// que pertenezca al sidebar. El sidebar se incluye más abajo.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistema de Ventas Tesis</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/styles.css"> 
    <style>
        /* Estilos de ejemplo para Sidebar y Contenido Principal */
        body { margin: 0; font-family: Arial, sans-serif; background-color: #f4f7f6; }
        .wrapper { display: flex; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; height: 100vh; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar a { color: #ecf0f1; text-decoration: none; display: block; padding: 10px 0; margin-bottom: 5px; border-radius: 4px; position: relative; }
        .sidebar a:hover { background-color: #34495e; }
        .content { flex-grow: 1; padding: 20px; }
        .badge {
            background-color: #e74c3c; /* Rojo de alerta */
            color: white;
            padding: 2px 6px;
            border-radius: 50%;
            font-size: 0.8em;
            position: absolute;
            right: 10px; /* Posicionamiento a la derecha del enlace */
            top: 12px;
            display: none; 
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <?php 
        // 1. Incluir el sistema de Mensajes Flash para Notificaciones
        require_once ROOT_PATH . 'app/views/layouts/flash_message.php';
        
        // 2. Incluir el Menú Lateral (Sidebar)
        require_once ROOT_PATH . 'app/views/layouts/sidebar.php';
        ?>

        <div class="content">
            ```