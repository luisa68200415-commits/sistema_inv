document.addEventListener('DOMContentLoaded', () => {
    const tabla = document.querySelector('#tabla-compra tbody');
    const totalSpan = document.getElementById('total-compra');
    const inputTotal = document.getElementById('input-total');
    const inputItems = document.getElementById('input-items');
    let items = [];
    let total = 0;

    document.getElementById('agregar-item').addEventListener('click', () => {
        const tipo = document.getElementById('tipo-producto').value;
        const varianteSelect = document.getElementById('variante-producto');
        const idVariante = varianteSelect.value;
        const nombreVariante = varianteSelect.options[varianteSelect.selectedIndex].text;
        const cantidad = parseInt(document.getElementById('cantidad').value);
        const costo = parseFloat(document.getElementById('costo-unitario').value);

        if (!tipo || !idVariante || cantidad <= 0 || costo <= 0) {
            alert('Completa todos los campos');
            return;
        }

        const subtotal = cantidad * costo;
        total += subtotal;

        items.push({
            tipo_producto: tipo,
            id_variante: idVariante,
            cantidad: cantidad,
            precio_unitario: costo,
            subtotal: subtotal
        });

        const fila = document.createElement('tr');
        fila.innerHTML = `
            <td>${tipo}</td>
            <td>${nombreVariante}</td>
            <td>${cantidad}</td>
            <td>${costo.toFixed(2)}</td>
            <td>${subtotal.toFixed(2)}</td>
            <td><button type="button" class="eliminar">X</button></td>
        `;
        tabla.appendChild(fila);

        totalSpan.textContent = total.toFixed(2);
        inputTotal.value = total.toFixed(2);
        inputItems.value = JSON.stringify(items);

        fila.querySelector('.eliminar').addEventListener('click', () => {
            tabla.removeChild(fila);
            total -= subtotal;
            totalSpan.textContent = total.toFixed(2);
            inputTotal.value = total.toFixed(2);
            items = items.filter(i => !(i.id_variante === idVariante && i.tipo_producto === tipo));
            inputItems.value = JSON.stringify(items);
        });
    });
});