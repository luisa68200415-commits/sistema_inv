<?php

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$titulo = "Editar Activo";
$boton = '<a href="/assets" class="btn-new">← Volver al listado</a>';

include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Actualizar Datos del Activo</div>

    <form method="POST" action="/assets/update" class="form-edit">

    <input type="hidden" name="id_activo" 
           value="<?= htmlspecialchars($activo['id_activo'] ?? '') ?>">

    <input type="hidden" name="csrf_token" 
           value="<?= htmlspecialchars($csrf_token) ?>">

    <label>Nombre del Activo:</label>
    <input type="text" name="nombre_activo" 
           value="<?= htmlspecialchars($activo['nombre_activo'] ?? '') ?>" required>

    <label>Categoría:</label>
    <input type="text" name="categoria" 
           value="<?= htmlspecialchars($activo['categoria'] ?? '') ?>" required>

    <label>Estado:</label>
    <select name="id_estado" required>
    <?php foreach ($estados as $estado): ?>
        <option value="<?= $estado['id_estado_activo'] ?>" 
            <?= ($activo['id_estado_activo'] ?? '') == $estado['id_estado_activo'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($estado['nombre_estado']) ?>
        </option>
    <?php endforeach; ?>
       </select>

    <label>Ubicación:</label>
    <input type="text" name="ubicacion" 
           value="<?= htmlspecialchars($activo['ubicacion'] ?? '') ?>" required>

    <label>Fecha de Adquisición:</label>
    <input type="date" name="fecha_adquisicion" 
           value="<?= htmlspecialchars($activo['fecha_adquisicion'] ?? '') ?>" required>

    <label>Fecha fuera de servicio (opcional):</label>
    <input type="date" name="fecha_fuera_servicio" 
           value="<?= htmlspecialchars($activo['fecha_fuera_servicio'] ?? '') ?>">

    <button type="submit" class="btn-new">Actualizar Activo</button>

</form>

</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
