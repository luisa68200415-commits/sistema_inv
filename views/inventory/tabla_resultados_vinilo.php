<?php if (!empty($variantes)): ?>
    <?php foreach ($variantes as $v): ?>
        <tr>
            <td><?= htmlspecialchars($v['tipo_producto'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['tipo_adhesivo'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['acabado'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['dimensiones'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['stock_actual'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>$<?= htmlspecialchars($v['precio_venta'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="/inventory/edit-vinilo?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>
                <a href="/inventory/delete-vinilo?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>" onclick="return confirm('¿Seguro que deseas eliminar esta variante?');">❌</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="7">No hay resultados</td></tr>
<?php endif; ?>