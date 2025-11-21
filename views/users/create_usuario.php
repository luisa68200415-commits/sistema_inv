<?php
$titulo = "Registrar Usuario";
$boton = '<a href="/users" class="btn-new">← Volver al listado</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Registrar Nuevo Usuario</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <form action="/users/create" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Apellido paterno:</label>
        <input type="text" name="apellido_paterno" required>

        <label>Apellido materno:</label>
        <input type="text" name="apellido_materno">

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required autocomplete="new-password">

        <label>Teléfono:</label>
        <input type="tel" name="telefono" pattern="[0-9]{10}" required placeholder="10 dígitos">

        <label>Rol:</label>
        <select name="id_rol" required>
            <?php foreach ($roles as $r): ?>
                <option value="<?= htmlspecialchars($r['id_rol'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($r['nombre_rol'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-new">Guardar Usuario</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
