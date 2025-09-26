<?php require_once ROOT_PATH . 'app/views/layouts/header.php'; ?>

<h2>Punto de Venta (POS)</h2>

<div class="pos-layout" style="display: flex; gap: 20px;">
    
    <div style="flex: 1;">
        <h3>Buscar Producto</h3>
        <input type="text" id="buscador" placeholder="Escribe nombre o código..." style="width: 100%; padding: 8px;">
        <div id="resultados_busqueda" style="border: 1px solid #ddd; max-height: 200px; overflow-y: auto; margin-top: 10px;">
            </div>
    </div>
    
    <div style="flex: 2; background-color: white; padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
        <h3>Carrito de Compras</h3>
        <table id="carrito_tabla" style="width: 100%;">
            <thead>
                <tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                </tbody>
        </table>
        
        <hr>
        <div style="text-align: right; font-size: 1.5em; font-weight: bold;">
            Total: <span id="total_venta">$0.00</span>
        </div>
        
        <button id="btn_pagar" style="margin-top: 20px; background-color: #27ae60;">Procesar Pago</button>
    </div>
</div>

<script>
    const carrito = {};
    const totalElement = document.getElementById('total_venta');
    const tablaCarrito = document.querySelector('#carrito_tabla tbody');
    const baseURL = '<?php echo BASE_URL; ?>'; 
    const csrfToken = '<?php echo App\Core\Session::get('csrf_token'); ?>'; // Token de seguridad

    // Función para actualizar el DOM del carrito
    function actualizarCarritoDOM() {
        let total = 0;
        tablaCarrito.innerHTML = '';
        
        for (const id in carrito) {
            const item = carrito[id];
            const subtotal = item.cantidad * item.precio;
            total += subtotal;
            
            const row = tablaCarrito.insertRow();
            row.innerHTML = `
                <td>${item.nombre}</td>
                <td><input type="number" min="1" value="${item.cantidad}" onchange="cambiarCantidad(${id}, this.value)" style="width: 50px;"></td>
                <td>$${item.precio.toFixed(2)}</td>
                <td>$${subtotal.toFixed(2)}</td>
            `;
        }
        totalElement.textContent = '$' + total.toFixed(2);
    }

    // Función para agregar o sumar un producto al carrito
    function agregarProducto(producto) {
        if (carrito[producto.id_producto]) {
            carrito[producto.id_producto].cantidad++;
        } else {
            carrito[producto.id_producto] = {
                id: producto.id_producto,
                nombre: producto.nombre_producto,
                precio: parseFloat(producto.precio_venta),
                cantidad: 1,
            };
        }
        actualizarCarritoDOM();
        document.getElementById('buscador').value = '';
        document.getElementById('resultados_busqueda').innerHTML = '';
    }

    // Lógica de búsqueda AJAX
    document.getElementById('buscador').addEventListener('keyup', function() {
        const query = this.value;
        if (query.length < 3) {
            document.getElementById('resultados_busqueda').innerHTML = '';
            return;
        }

        fetch(baseURL + 'venta/buscar_producto', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `query=${query}` 
        })
        .then(response => response.json())
        .then(data => {
            const resultadosDiv = document.getElementById('resultados_busqueda');
            resultadosDiv.innerHTML = '';
            data.forEach(p => {
                const item = document.createElement('div');
                item.style.padding = '8px';
                item.style.borderBottom = '1px solid #eee';
                item.textContent = `${p.nombre_producto} ($${p.precio_venta}) - Stock: ${p.stock_actual}`;
                item.style.cursor = 'pointer';
                item.onclick = () => agregarProducto(p);
                resultadosDiv.appendChild(item);
            });
        });
    });

    // Lógica de Procesar Pago
    document.getElementById('btn_pagar').addEventListener('click', function() {
        if (Object.keys(carrito).length === 0) {
            alert('El carrito está vacío.');
            return;
        }

        const itemsParaVenta = Object.values(carrito).map(item => ({
            id_producto: item.id,
            cantidad: item.cantidad,
            precio_unitario: item.precio,
        }));
        
        const totalVenta = parseFloat(totalElement.textContent.replace('$', ''));

        fetch(baseURL + 'venta/procesar_venta', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                // Incluir el token CSRF en las cabeceras para seguridad
                'X-CSRF-TOKEN': csrfToken 
            },
            body: JSON.stringify({
                items: itemsParaVenta,
                total: totalVenta
            })
        })
        .then(response => response.json())
        .then(result => {
            alert(result.message);
            if (result.success) {
                // Reiniciar el carrito
                Object.keys(carrito).forEach(k => delete carrito[k]);
                actualizarCarritoDOM();
            }
        });
    });
</script>

<?php require_once ROOT_PATH . 'app/views/layouts/footer.php'; ?>