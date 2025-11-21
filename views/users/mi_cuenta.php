<?php
$titulo = "Mi Cuenta";
$boton = '<a href="/home" class="btn-new">← Regresar al Dashboard</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Datos Personales</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <!-- Formulario para actualizar datos -->
    <form method="POST" action="/mi-cuenta/editar">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label>Correo:</label>
        <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label>Teléfono:</label>
        <input type="tel" name="telefono" value="<?= htmlspecialchars($usuario['telefono'], ENT_QUOTES, 'UTF-8') ?>" pattern="[0-9]{10}" required placeholder="10 dígitos">

        <button type="submit" class="btn-new">Actualizar Datos</button>
    </form>
</div>

<!-- FOTO DE PERFIL -->
<div class="table-container">
    <div class="table-title">Foto de Perfil</div>

    <img src="/public/img/default-user.png"
         alt="Foto de perfil"
         width="120"
         style="border-radius:8px; margin-bottom:10px;">

    <form method="POST" action="/mi-cuenta/foto" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="file" name="foto_perfil" accept="image/*" required>
        <button type="submit" class="btn-new">Actualizar Foto</button>
    </form>
</div>

<!-- CONTACTOS ALTERNOS -->
<div class="table-container">
    <div class="table-title">Contactos Alternos</div>

    <?php if (!empty($contactos)): ?>
        <ul style="list-style:none; padding:0;">
            <?php foreach ($contactos as $c): ?>
                <li style="margin-bottom:8px;">
                    <strong><?= htmlspecialchars($c['tipo_contacto'], ENT_QUOTES, 'UTF-8') ?>:</strong>
                    <?= htmlspecialchars($c['valor_contacto'], ENT_QUOTES, 'UTF-8') ?>

                    <a href="/mi-cuenta/eliminar-contacto?id=<?= htmlspecialchars($c['id_contacto'], ENT_QUOTES, 'UTF-8') ?>"
                       onclick="return confirm('¿Seguro que deseas eliminar este contacto?');"
                       style="color:red; margin-left:10px;">
                       Eliminar
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No tienes contactos alternos registrados.</p>
    <?php endif; ?>

    <!-- Formulario para agregar contacto -->
    <form method="POST" action="/mi-cuenta/agregar-contacto">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Tipo de contacto:</label>
        <select name="tipo_contacto" required>
            <option value="Teléfono">Teléfono</option>
            <option value="Email">Email</option>
            <option value="WhatsApp">WhatsApp</option>
        </select>

        <label>Valor:</label>
        <input type="text" name="valor_contacto" required>

        <button type="submit" class="btn-new">Agregar</button>
    </form>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
