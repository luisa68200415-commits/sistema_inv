<?php
$titulo = "Registrar Nueva Playera";
$boton = '<a href="/inventory" class="btn-new">← Volver</a>';
include __DIR__ . '/../layout.php';

// Obtener datos del formulario
$datos = (new InventoryController())->obtenerDatosFormulario();
$colores = $datos['colores'];
$tallas = $datos['tallas'];
$generos = $datos['generos'];
$modelos = $datos['modelos'];
?>

<div class="table-container">
    <div class="table-title">Formulario</div>

    <form action="/inventory/create" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Producto base:</label>
        <select name="tipo" required>
            <option value="Playera">Playera</option>
            <option value="Sudadera">Sudadera</option>
            <option value="Camisa">Camisa</option>
        </select>

        <label>Nombre del Producto:</label>
        <input type="text" name="nombre_variante" required>

        <label>Color:</label>
        <select name="id_color" required>
            <option value="">Seleccione un color</option>
            <?php foreach ($colores as $color): ?>
                <option value="<?= htmlspecialchars($color['id_color']) ?>">
                    <?= htmlspecialchars($color['nombre_color']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Talla:</label>
        <select name="id_talla" required>
            <option value="">Seleccione una talla</option>
            <?php foreach ($tallas as $talla): ?>
                <option value="<?= htmlspecialchars($talla['id_talla']) ?>">
                    <?= htmlspecialchars($talla['nombre_talla']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Género:</label>
        <select name="id_genero" required>
            <option value="">Seleccione género</option>
            <?php foreach ($generos as $genero): ?>
                <option value="<?= htmlspecialchars($genero['id_genero']) ?>">
                    <?= htmlspecialchars($genero['nombre_genero']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Modelo:</label>
        <select name="id_modelo_playera" required>
            <option value="">Seleccione modelo</option>
            <?php foreach ($modelos as $modelo): ?>
                <option value="<?= htmlspecialchars($modelo['id_modelo_playera']) ?>">
                    <?= htmlspecialchars($modelo['nombre_modelo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Stock inicial:</label>
        <input type="number" name="stock_actual" min="0" required>

        <label>Stock mínimo:</label>
        <input type="number" name="stock_minimo" min="0" required>

        <label>Costo unitario:</label>
        <input type="number" name="costo_unitario" step="0.01" min="0" required>

        <label>Precio de venta:</label>
        <input type="number" name="precio_venta" step="0.01" min="0" required>

        <button type="submit" class="btn-new">Guardar</button>
    </form>
</div>

</section>
</main>
</div>

</body>
</html>
