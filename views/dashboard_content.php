<h3>Resumen del Inventario</h3>

<!-- Totales por categoría -->
<h4>📦 Totales por Categoría</h4>
<?php if (!empty($totales)): ?>
<table border="1" cellpadding="5">
    <tr>
        <th>Categoría</th>
        <th>Variantes Activas</th>
        <th>Stock Total</th>
    </tr>
    <?php foreach ($totales as $categoria => $data): ?>
        <tr>
            <td><?= htmlspecialchars($categoria) ?></td>
            <td><?= htmlspecialchars($data['variantes']) ?></td>
            <td><?= htmlspecialchars($data['stock']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<p>No hay datos de inventario.</p>
<?php endif; ?>

<hr>

<!-- Alertas -->
<h4>⚠️ Alertas de Stock Mínimo</h4>
<?php if (!empty($alertas)): ?>
    <ul>
        <?php foreach ($alertas as $a): ?>
            <li>
                [<?= htmlspecialchars($a['tipo']) ?>] <?= htmlspecialchars($a['nombre']) ?>:
                <?= $a['stock_actual'] ?> unidades (mínimo: <?= $a['stock_minimo'] ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No hay alertas de stock mínimo.</p>
<?php endif; ?>

<hr>

<!-- Accesos rápidos -->
<h4>Accesos Rápidos</h4>
<a href="/inventory">Inventario Playeras</a> |
<a href="/inventory/vinilos">Inventario Vinilos</a> |
<a href="/inventory/lonas">Inventario Lonas</a> |
<a href="/assets">Activos</a> |
<a href="/users">Usuarios</a>