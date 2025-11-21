<?php
// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$titulo = "Agregar Variante de Lona";
$boton = '<a href="/inventory/lonas" class="btn-new">← Volver al Inventario</a>';

include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Registrar Nueva Variante de Lona</div>

    <?php mostrarMensajes('error'); ?>
    <?php mostrarMensajes('success'); ?>

    <form method="POST" action="/inventory/create-lona">

        <!-- CSRF TOKEN -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

        <!-- Producto base -->
        <label>Producto base:</label>
        <select name="id_producto" required>
            <?php foreach ($productos as $p): ?>
                <option value="<?= htmlspecialchars($p['id_producto']) ?>">
                    <?= htmlspecialchars($p['tipo_producto']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Tipo de lona -->
        <label>Tipo de lona:</label>
        <input type="text" name="tipo_lona" required>

        <!-- Acabado -->
        <label>Acabado:</label>
        <input type="text" name="acabado" required>

        <!-- Dimensiones -->
        <label>Dimensiones:</label>
        <input type="text" name="dimensiones" required>

        <!-- Color -->
        <label>Color:</label>
        <select name="id_color" required>
            <?php foreach ($colores as $c): ?>
                <option value="<?= htmlspecialchars($c['id_color']) ?>">
                    <?= htmlspecialchars($c['nombre_color']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Stock inicial -->
        <label>Stock inicial:</label>
        <input type="number" name="stock_actual" min="0" required>

        <!-- Precio de venta -->
        <label>Precio de venta:</label>
        <input type="number" step="0.01" name="precio_venta" required>

        <button type="submit" class="btn-new">Guardar Variante</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
