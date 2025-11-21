<?php
// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$titulo = "Editar Variante de Vinilo";
$boton = '<a href="/inventory/vinilos" class="btn-new">← Volver al Inventario</a>';

include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Actualizar Datos de la Variante</div>

    <?php mostrarMensajes('error'); ?>
    <?php mostrarMensajes('success'); ?>

    <!-- Información no editable -->
    <div class="info-box">
        <p><strong>Producto:</strong> <?= htmlspecialchars($variante['tipo_producto'] ?? '') ?></p>
        <p><strong>Tipo de adhesivo:</strong> <?= htmlspecialchars($variante['tipo_adhesivo'] ?? '') ?></p>
        <p><strong>Acabado:</strong> <?= htmlspecialchars($variante['acabado'] ?? '') ?></p>
        <p><strong>Dimensiones:</strong> <?= htmlspecialchars($variante['dimensiones'] ?? '') ?></p>
        <p><strong>Color:</strong> <?= htmlspecialchars($variante['nombre_color'] ?? 'Sin color') ?></p>
    </div>

    <!-- Formulario -->
    <form method="POST" action="/inventory/edit_vinilo">

        <!-- CSRF -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="hidden" name="id_variante" value="<?= htmlspecialchars($variante['id_variante']) ?>">

        <!-- Campos editables -->
        <label>Stock actual:</label>
        <input type="number" name="stock_actual" value="<?= htmlspecialchars($variante['stock_actual']) ?>" min="0" required>

        <label>Precio de venta:</label>
        <input type="number" step="0.01" name="precio_venta" value="<?= htmlspecialchars($variante['precio_venta']) ?>" required>

        <button type="submit" class="btn-new">Actualizar Variante</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
