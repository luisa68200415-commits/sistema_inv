<?php
$titulo = "Editar Usuario";
$boton = '<a href="/users" class="btn-new">← Volver al listado</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Actualizar Datos del Usuario</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <form action="/users/update" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label>Apellido paterno:</label>
        <input type="text" name="apellido_paterno" value="<?= htmlspecialchars($usuario['apellido_paterno'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label>Apellido materno:</label>
        <input type="text" name="apellido_materno" value="<?= htmlspecialchars($usuario['apellido_materno'], ENT_QUOTES, 'UTF-8') ?>">

        <label>Correo electrónico:</label>
        <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label>Teléfono:</label>
        <input type="tel" name="telefono" value="<?= htmlspecialchars($usuario['telefono'], ENT_QUOTES, 'UTF-8') ?>" pattern="[0-9]{10}" required placeholder="10 dígitos">

        <label>Rol:</label>
        <select name="id_rol" required>
            <?php foreach ($roles as $r): ?>
                <option value="<?= htmlspecialchars($r['id_rol'], ENT_QUOTES, 'UTF-8') ?>" <?= $r['id_rol'] == $usuario['id_rol'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['nombre_rol'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-new">Actualizar Usuario</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
