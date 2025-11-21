<?php


// Generar token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$titulo = "Registrar Activo";
$boton = '<a href="/assets" class="btn-new">← Volver al listado</a>';

include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Registrar Nuevo Activo</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <form action="/assets/store" method="POST">

        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

        <label>Nombre del Activo:</label>
        <input type="text" name="nombre_activo" required>

        <label>Categoría:</label>
        <select name="id_categoria" required>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= htmlspecialchars($c['id_categoria']) ?>">
                    <?= htmlspecialchars($c['nombre_categoria']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Estado:</label>
        <select name="id_estado_activo" required>
            <?php foreach ($estados as $e): ?>
                <option value="<?= htmlspecialchars($e['id_estado_activo']) ?>">
                    <?= htmlspecialchars($e['nombre_estado']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Ubicación:</label>
        <input type="text" name="ubicacion" required>

        <label>Fecha de Adquisición:</label>
        <input type="date" name="fecha_adquisicion" required>

        <label>Fecha fuera de servicio (opcional):</label>
        <input type="date" name="fecha_fuera_servicio">

        <button type="submit" class="btn-new">Guardar Activo</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
