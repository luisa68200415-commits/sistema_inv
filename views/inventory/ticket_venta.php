<div class="table-container">
    <div class="table-title">Ticket de Venta</div>

    <p><strong>Fecha:</strong> <?= htmlspecialchars($venta['fecha']) ?></p>
    <p><strong>Total:</strong> $<?= htmlspecialchars($venta['total']) ?></p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Variante</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalles as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['producto']) ?></td>
                    <td><?= htmlspecialchars($d['variante']) ?></td>
                    <td><?= htmlspecialchars($d['cantidad']) ?></td>
                    <td>$<?= htmlspecialchars($d['precio']) ?></td>
                    <td>$<?= htmlspecialchars($d['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="ticket-actions">
        <a href="/ventas" class="btn-new">← Volver</a>
        <a href="/ventas/imprimir?id=<?= urlencode($venta['id_venta']) ?>" class="btn-print" target="_blank">🖨 Imprimir Ticket</a>
    </div>
</div>

</section>
</main>
</div>
</body>
</html>
