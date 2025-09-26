<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<h1>Panel de Administración | BI 📊</h1>

<div style="display: flex; gap: 20px; margin-bottom: 30px;">
    <div style="padding: 20px; background-color: #3498db; color: white; border-radius: 8px;">
        <h3>Alertas ROP Pendientes</h3>
        <p style="font-size: 2em;"><?php echo htmlspecialchars($metricas['alertas_rop_activas']); ?></p>
        <small>Acceder a <a href="<?php echo BASE_URL; ?>inventario/alertas_rop" style="color: yellow;">Alertas ROP</a></small>
    </div>
    </div>


<div style="display: flex; gap: 30px;">
    <div style="flex: 1; background: white; padding: 20px; border-radius: 8px;">
        <h3>Ventas Totales por Día (Últimos 7 Días)</h3>
        <canvas id="ventasSemanaChart"></canvas>
    </div>
    <div style="flex: 1; background: white; padding: 20px; border-radius: 8px;">
        <h3>Top 5 Productos Vendidos (30 Días)</h3>
        <canvas id="topProductosChart"></canvas>
    </div>
</div>

<script>
    // ----------------------------------------------------
    // 1. PREPARACIÓN DE DATOS PHP a JS
    // ----------------------------------------------------
    const datosVentas = <?php echo json_encode($ventas_semana); ?>;
    const datosTopProductos = <?php echo json_encode($top_productos); ?>;
    
    // ----------------------------------------------------
    // 2. GRÁFICO DE VENTAS POR DÍA
    // ----------------------------------------------------
    const dias = datosVentas.map(item => item.dia);
    const totales = datosVentas.map(item => item.ventas_total);

    new Chart(document.getElementById('ventasSemanaChart'), {
        type: 'line',
        data: {
            labels: dias,
            datasets: [{
                label: 'Ventas Totales ($)',
                data: totales,
                backgroundColor: 'rgba(52, 152, 219, 0.5)',
                borderColor: '#3498db',
                borderWidth: 2
            }]
        }
    });

    // ----------------------------------------------------
    // 3. GRÁFICO DE TOP 5 PRODUCTOS
    // ----------------------------------------------------
    const productosNombres = datosTopProductos.map(item => item.producto);
    const productosCantidades = datosTopProductos.map(item => item.cantidad_vendida);
    
    new Chart(document.getElementById('topProductosChart'), {
        type: 'bar',
        data: {
            labels: productosNombres,
            datasets: [{
                label: 'Cantidad Vendida',
                data: productosCantidades,
                backgroundColor: [
                    '#2ecc71', '#3498db', '#9b59b6', '#f1c40f', '#e67e22'
                ],
            }]
        },
        options: {
            indexAxis: 'y', // Hace el gráfico horizontal
        }
    });

</script>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>