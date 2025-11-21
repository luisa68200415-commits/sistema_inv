<?php
$titulo = "Registrar Venta";
$boton = '<a href="/home">← Volver al Dashboard</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Registrar Venta</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <form action="/ventas/procesar" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarCSRF(), ENT_QUOTES, 'UTF-8') ?>">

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

        <button type="button" id="agregar-item" class="btn-new">Agregar</button>

        <table id="tabla-venta">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Variante</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <p class="total-text">Total: <span id="total-venta">0</span></p>

        <input type="hidden" name="total_venta" id="input-total">
        <input type="hidden" name="items" id="input-items">

        <button type="submit" class="btn-new">Confirmar Venta</button>
    </form>
</div>

<script src="/public/js/ventas.js"></script>

</section>
</main>
</div>
</body>
</html>
