<?php
$titulo = "Inventario de Lonas";
$boton = '<a href="/inventory/create-lona" class="btn-new"> Nueva variante </a>';
include __DIR__ . '/../layout.php';
?>
<div class="table-container">
    <div class="table-title">Listado de Variantes de Lonas</div>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Tipo de Lona</th>
                <th>Acabado</th>
                <th>Dimensiones</th>
                <th>Color</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($variantes)): ?>
                <?php foreach($variantes as $v): ?>
                <tr>
                    <td><?= htmlspecialchars($v['tipo_producto'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['tipo_lona'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['acabado'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['dimensiones'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['color'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['stock_actual'] ?? '') ?></td>
                    <td>$<?= htmlspecialchars($v['precio_venta'] ?? '') ?></td>
                    <td class="acciones">
                        <a href="/inventory/edit-lona?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>
                    <a href="/inventory/delete-lona?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>" onclick="return confirm('¿Seguro que deseas eliminar esta variante?');">❌</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">No hay variantes registradas.</td></tr>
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