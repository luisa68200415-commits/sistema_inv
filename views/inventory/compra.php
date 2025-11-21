<?php
$titulo = "Registrar Compra";
$boton = '<a href="/home">← Volver al Dashboard</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Registrar Compra</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <form method="POST" action="/compras/procesar">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Proveedor:</label>
        <select name="proveedor" required>
            <?php foreach ($proveedores as $prov): ?>
                <option value="<?= htmlspecialchars($prov['id_proveedor'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($prov['nombre_proveedor'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Producto:</label>
        <select id="tipo-producto" class="select-box" required>
            <option value="">Seleccione</option>
            <option value="playera">Playera</option>
            <option value="vinilo">Vinilo</option>
            <option value="lona">Lona</option>
        </select>

        <label>Variante:</label>
        <select id="variante-producto" class="select-box" required></select>

        <label>Cantidad:</label>
        <input type="number" id="cantidad" min="1" required>

        <label>Costo Unitario:</label>
        <input type="number" id="costo-unitario" step="0.01" min="0" required>

        <button type="button" id="agregar-item" class="btn-new">Agregar</button>

        <table id="tabla-compra">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Variante</th>
                    <th>Cantidad</th>
                    <th>Costo Unitario</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <p class="total-text">Total: $<span id="total-compra">0</span></p>

        <input type="hidden" name="total_compra" id="input-total">
        <input type="hidden" name="items" id="input-items">

        <button type="submit" class="btn-new">Confirmar Compra</button>
    </form>
</div>

<script src="/public/js/compras.js"></script>

</section>
</main>
</div>
</body>
</html>
