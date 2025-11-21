document.addEventListener('DOMContentLoaded', () => {
    const tipoSelect = document.getElementById('tipo-producto');
    const varianteSelect = document.getElementById('variante-producto');
    const cantidadInput = document.getElementById('cantidad');
    const agregarBtn = document.getElementById('agregar-item');
    const tablaBody = document.querySelector('#tabla-venta tbody');
    const totalSpan = document.getElementById('total-venta');
    const inputTotal = document.getElementById('input-total');
    const inputItems = document.getElementById('input-items');

    let items = [];
    let total = 0;

    // ✅ Cargar variantes dinámicamente
    tipoSelect.addEventListener('change', function () {
        const tipo = this.value;
        varianteSelect.innerHTML = '<option value="">Cargando...</option>';

        if (!tipo) {
            varianteSelect.innerHTML = '<option value="">Seleccione tipo</option>';
            return;
        }

        fetch(`/ajax/variantes?tipo=${tipo}`)
            .then(response => response.json())
            .then(data => {
                varianteSelect.innerHTML = '<option value="">Seleccione variante</option>';
                data.forEach(item => {
                    let nombre = '';
                    let precio = 0;

                    if (tipo === 'playera') {
                        nombre = `${item.nombre_variante} (${item.nombre_color}, ${item.nombre_talla})`;
                        precio = item.precio_venta;
                    } else if (tipo === 'vinilo') {
                        nombre = `${item.tipo_adhesivo} ${item.acabado} ${item.dimensiones}`;
                        precio = item.precio_venta;
                    } else if (tipo === 'lona') {
                        nombre = `${item.tipo_lona} ${item.dimensiones}`;
                        precio = item.precio_venta;
                    }

                    const option = document.createElement('option');
                    option.value = item.id_variante;
                    option.textContent = nombre;
                    option.dataset.precio = precio;
                    varianteSelect.appendChild(option);
                });
            })
            .catch(err => {
                console.error('Error cargando variantes:', err);
                varianteSelect.innerHTML = '<option value="">Error al cargar</option>';
            });
    });

    // ✅ Agregar producto a la tabla
    agregarBtn.addEventListener('click', () => {
        const tipo = tipoSelect.value;
        const idVariante = varianteSelect.value;
        const nombreVariante = varianteSelect.options[varianteSelect.selectedIndex]?.text;
        const cantidad = parseInt(cantidadInput.value);
        const precio = parseFloat(varianteSelect.options[varianteSelect.selectedIndex]?.dataset.precio);

        if (!tipo || !idVariante || cantidad <= 0) {
            alert('Completa todos los campos');
            return;
        }

        const subtotal = cantidad * precio;
        total += subtotal;

        items.push({
            tipo_producto: tipo,
            id_variante: idVariante,
            cantidad: cantidad,
            precio_unitario: precio,
            subtotal: subtotal
        });

        const fila = document.createElement('tr');
        fila.innerHTML = `
            <td>${tipo}</td>
            <td>${nombreVariante}</td>
            <td>${cantidad}</td>
            <td>${precio.toFixed(2)}</td>
            <td>${subtotal.toFixed(2)}</td>
            <td><button type="button" class="eliminar">X</button></td>
        `;
        tablaBody.appendChild(fila);

        totalSpan.textContent = total.toFixed(2);
        inputTotal.value = total.toFixed(2);
        inputItems.value = JSON.stringify(items);

        // ✅ Eliminar fila
        fila.querySelector('.eliminar').addEventListener('click', () => {
            tablaBody.removeChild(fila);
            total -= subtotal;
            totalSpan.textContent = total.toFixed(2);
            inputTotal.value = total.toFixed(2);
            items = items.filter(i => !(i.id_variante === idVariante && i.tipo_producto === tipo));
            inputItems.value = JSON.stringify(items);
        });
    });
});