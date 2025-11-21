<?php
$titulo = "Dashboard";
include 'layout.php';
?>

<div class="dashboard">
    <div class="card">
        <i class="fa-solid fa-file-invoice"></i>
        <h4>Resumen de Inventario</h4>
        <span class="count"><?= htmlspecialchars($resumenInventario ?? 0) ?></span>
    </div>

    <div class="card">
    <i class="fa-solid fa-boxes-stacked"></i>
    <h4>Alertas de Stock</h4>
    <span class="count"><?= htmlspecialchars($alertasStock ?? 0) ?></span>
</div>

    <div class="card">
        <i class="fa-solid fa-dollar-sign"></i>
        <h4>Ventas Totales</h4>
        <span class="count">$<?= number_format($totalVentas ?? 0, 2) ?></span>
    </div>

    <div class="card">
        <i class="fa-solid fa-cart-shopping"></i>
        <h4>Compras</h4>
        <span class="count"><?= htmlspecialchars($totalCompras ?? 0) ?></span>
    </div>
</div>

<div class="dashboard-links">
    <a href="/inventario" class="btn-new">📦 Ver Inventario</a>
    <a href="/ventas" class="btn-new">🧾 Registrar Venta</a>
    <a href="/compras" class="btn-new">🛒 Registrar Compra</a>
</div>

</section>
</main>
</div>
</body>
</html>

