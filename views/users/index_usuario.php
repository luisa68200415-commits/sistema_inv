<?php
$titulo = "Listado de Usuarios";
$boton = '<a href="/users/create" class="btn-new">➕ Registrar nuevo usuario</a>';
include __DIR__ . '/../layout.php';
?>

<div class="table-container">
    <div class="table-title">Usuarios Registrados</div>

    <?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>

    <table>
        <thead>
            <tr>
                <th>Nombre completo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellido_paterno'] . ' ' . $u['apellido_materno'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['nombre_rol'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="acciones">

                            <a href="/users/edit?id=<?= htmlspecialchars($u['id_usuario'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>

                            <a href="/users/delete?id=<?= htmlspecialchars($u['id_usuario'], ENT_QUOTES, 'UTF-8') ?>"
                               onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">❌</a>

                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No hay usuarios registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</section>
</main>
</div>

<script src="/public/js/search.js"></script>
</body>
</html>
