<?php
// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$titulo = "Editar Variante de Playera";
$boton = '<a href="/inventory" class="btn-new">← Volver al Inventario</a>';

include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Actualizar Datos de la Variante</div>

    <?php mostrarMensajes('error'); ?>
    <?php mostrarMensajes('success'); ?>

    <form method="POST" action="/inventory/edit" class="form-edit">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="hidden" name="id_variante" value="<?= htmlspecialchars($variante['id_variante']) ?>">

        <!-- Datos no editables -->
        <label>Tipo:</label>
        <input type="text" value="<?= htmlspecialchars($variante['tipo_producto']) ?>" disabled>

        <label>Nombre:</label>
        <input type="text" value="<?= htmlspecialchars($variante['nombre_variante']) ?>" disabled>

        <label>Color:</label>
        <input type="text" value="<?= htmlspecialchars($variante['nombre_color']) ?>" disabled>

        <label>Talla:</label>
        <input type="text" value="<?= htmlspecialchars($variante['nombre_talla']) ?>" disabled>

        <label>Género:</label>
        <input type="text" value="<?= htmlspecialchars($variante['nombre_genero']) ?>" disabled>

        <label>Modelo:</label>
        <input type="text" value="<?= htmlspecialchars($variante['nombre_modelo']) ?>" disabled>

        <!-- Campos editables -->
        <label>Stock actual:</label>
        <input type="number" name="stock_actual" value="<?= htmlspecialchars($variante['stock_actual']) ?>" min="0" required>

        <label>Stock mínimo:</label>
        <input type="number" name="stock_minimo" value="<?= htmlspecialchars($variante['stock_minimo']) ?>" min="0" required>

        <label>Costo unitario:</label>
        <input type="number" step="0.01" name="costo_unitario" value="<?= htmlspecialchars($variante['costo_unitario']) ?>" required>

        <label>Precio venta:</label>
        <input type="number" step="0.01" name="precio_venta" value="<?= htmlspecialchars($variante['precio_venta']) ?>" required>

        <button type="submit" class="btn-new">Actualizar Variante</button>
    </form>
</div>

</section>
</main>
</div>

</body>
</html>
