<?php
$titulo = "Inventario de Activos";
$boton = '<a href="/assets/create" class="btn-new">Registrar nuevo activo</a>';
include __DIR__ . '/../layout.php';
?>
<div class="table-container">
    <div class="table-title">Listado de Activos</div>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Ubicación</th>
                <th>Fecha Adquisición</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($activos)): ?>
                <?php foreach($activos as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['nombre_activo'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['nombre_categoria'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['nombre_estado'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['ubicacion'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['fecha_adquisicion'] ?? '') ?></td>
                    <td class="acciones">
                        <a href="/assets/edit?id=<?= htmlspecialchars($a['id_activo'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>
                        <a href="/assets/delete?id=<?= htmlspecialchars($a['id_activo'], ENT_QUOTES, 'UTF-8') ?>" onclick="return confirm('¿Seguro que deseas eliminar este activo?');">❌</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">No hay activos registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</section>
</main>
</div>
/public/js/search.js</script>
</body>
</html>