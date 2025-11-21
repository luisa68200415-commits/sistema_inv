<?php
$titulo = "Inventario de Playeras";
$boton = '<a href="/inventory/create" class="btn-new">+ Nueva Variante</a>';
include __DIR__ . '/../layout.php';
?>
<div class="table-container">
    <div class="table-title">Listado de Variantes de Playeras</div>
<?php mostrarMensaje('error'); ?>
    <?php mostrarMensaje('success'); ?>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Color</th>
                <th>Talla</th>
                <th>Género</th>
                <th>Modelo</th>
                <th>Stock</th>
                <th>Stock Mínimo</th>
                <th>Costo</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($variantes)): ?>
                <?php foreach ($variantes as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['tipo_producto']) ?></td>
                        <td><?= htmlspecialchars($v['color']) ?></td>
                        <td><?= htmlspecialchars($v['talla']) ?></td>
                        <td><?= htmlspecialchars($v['genero']) ?></td>
                        <td><?= htmlspecialchars($v['modelo']) ?></td>
                        <td><?= htmlspecialchars($v['stock_actual']) ?></td>
                        <td><?= htmlspecialchars($v['stock_minimo']) ?></td>
                        <td>$<?= htmlspecialchars($v['costo_unitario']) ?></td>
                        <td>$<?= htmlspecialchars($v['precio_venta']) ?></td>
                        <td class="acciones">
                            <a href="/inventory/edit?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>
                        <a href="/inventory/delete?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>" onclick="return confirm('¿Seguro que deseas eliminar esta variante?');">❌</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="10">No hay variantes registradas.</td></tr>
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
