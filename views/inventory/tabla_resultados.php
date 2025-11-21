<?php if (!empty($variantes)): ?>
    <?php foreach ($variantes as $v): ?>
        <tr>
            <td><?= htmlspecialchars('Playera', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['nombre_variante'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['nombre_color'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['nombre_talla'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['nombre_genero'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['nombre_modelo'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['stock_actual'] ?? '0', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($v['stock_minimo'] ?? '0', ENT_QUOTES, 'UTF-8') ?></td>
            <td>$<?= htmlspecialchars($v['costo_unitario'] ?? '0.00', ENT_QUOTES, 'UTF-8') ?></td>
            <td>$<?= htmlspecialchars($v['precio_venta'] ?? '0.00', ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="/inventory/edit?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>">✏️</a>
                <a href="/inventory/delete?id=<?= htmlspecialchars($v['id_variante'], ENT_QUOTES, 'UTF-8') ?>" onclick="return confirm('¿Seguro que deseas eliminar esta variante?');">❌</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="11">No hay resultados</td></tr>
<?php endif; ?>