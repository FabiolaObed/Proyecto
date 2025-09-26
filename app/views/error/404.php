<?php 
// No incluimos header/footer para que la página 404 sea ligera y simple
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>404 - Página No Encontrada</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f8f8f8; color: #333; }
        .error-box { max-width: 600px; margin: 0 auto; padding: 30px; border: 1px solid #ddd; border-radius: 8px; background-color: white; }
        h1 { font-size: 5em; color: #e74c3c; margin-bottom: 0; }
        p { font-size: 1.2em; }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="error-box">
        <h1>404</h1>
        <h2>Lo Sentimos, Página No Encontrada</h2>
        <p>La ruta a la que intentaste acceder no existe:</p>
        <p style="color: #c0392b; font-style: italic;"><?php echo htmlspecialchars($path ?? 'Ruta desconocida'); ?></p>
        <p>Por favor, regresa a la página de inicio:</p>
        <a href="<?php echo BASE_URL; ?>dashboard/index">Ir al Dashboard</a>
    </div>
</body>
</html>