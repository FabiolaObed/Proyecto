<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2 style="color: #8e44ad;"><?php echo htmlspecialchars($titulo ?? 'Reportes'); ?></h2>
<p><?php echo htmlspecialchars($info ?? 'Vista de reportes.'); ?></p>

<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
    
    <div style="padding: 20px; background-color: #ecf0f1; border-radius: 5px; border-left: 5px solid #2980b9;">
        <h3>Ventas Globales (Mes)</h3>
        <p style="font-size: 2em; color: #2980b9;">$12,450.00</p>
        <small>Comparado con el mes anterior (+12%)</small>
    </div>

    <div style="padding: 20px; background-color: #ecf0f1; border-radius: 5px; border-left: 5px solid #27ae60;">
        <h3>Ahorro Estimado por ROP</h3>
        <p style="font-size: 2em; color: #27ae60;">$540.00</p>
        <small>Reducción de costos por inventario obsoleto/urgencia.</small>
    </div>

    <div style="grid-column: span 2; padding: 20px; background-color: white; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.05);">
        <h3>Top 5 Productos Vendidos (Gráfica)</h3>
        <div style="height: 300px; background-color: #f7f9f9; text-align: center; line-height: 300px; color: #7f8c8d;">
            [Espacio para Gráfica de Barras o Torta]
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>