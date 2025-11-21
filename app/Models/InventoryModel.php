<?php
require_once __DIR__ . '/../Core/Database.php';

class InventoryModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
// ✅ Contar productos activos
    public function contarProductos() {
        $sql = "SELECT COUNT(*) FROM Activos WHERE activo = TRUE";
        return $this->db->query($sql)->fetchColumn();
    }

    // ✅ Contar alertas de stock mínimo
    public function contarAlertasStock() {
    $total = 0;

    // Playeras y Lonas: usan stock_minimo
    $tablasConMinimo = ['Playeras_Variantes', 'Lonas_Variantes'];
    foreach ($tablasConMinimo as $tabla) {
        $sql = "SELECT COUNT(*) FROM $tabla WHERE stock_actual <= stock_minimo";
        $total += (int)$this->db->query($sql)->fetchColumn();
    }

    // Vinilos: alerta si stock_actual = 0
    $sqlVinilos = "SELECT COUNT(*) FROM Vinilos_Variantes WHERE stock_actual = 0";
    $total += (int)$this->db->query($sqlVinilos)->fetchColumn();

    return $total;
}

    public function obtenerColores() {
    return $this->db->query("SELECT id_color, nombre_color FROM Colores")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerTallas() {
    return $this->db->query("SELECT id_talla, nombre_talla FROM Tallas")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerGeneros() {
    return $this->db->query("SELECT id_genero, nombre_genero FROM Generos")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerModelosPlayera() {
    return $this->db->query("SELECT id_modelo_playera, nombre_modelo FROM Modelos_Playera")->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerProductos() {
    $sql = "SELECT id_producto, tipo_producto FROM Productos";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
/** ===========================
 *  MÉTODOS PARA PLAYERAS
 * =========================== */

    /** Obtener todas las variantes de playeras */
    public function obtenerVariantesPlayeras() {
    $sql = "SELECT
        pv.id_variante,
        pv.nombre_variante,
        pv.stock_actual,
        pv.stock_minimo,
        pv.costo_unitario,
        pv.precio_venta,
        c.nombre_color AS color,
        t.nombre_talla AS talla,
        g.nombre_genero AS genero,
        m.nombre_modelo AS modelo,
        'Playera' AS tipo_producto
    FROM Playeras_Variantes pv
    JOIN Colores c ON pv.id_color = c.id_color
    JOIN Tallas t ON pv.id_talla = t.id_talla
    JOIN Generos g ON pv.id_genero = g.id_genero
    JOIN Modelos_Playera m ON pv.id_modelo_playera = m.id_modelo_playera
    WHERE pv.activo = TRUE
    ORDER BY pv.id_variante DESC";

    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

    /** Crear nueva variante de playera */
    public function crearVariantePlayera($data) {
        try {
            $sql = "INSERT INTO Playeras_Variantes (
                        id_producto, nombre_variante, id_color, id_talla, id_genero, id_modelo_playera,
                        stock_actual, stock_minimo, costo_unitario, precio_venta, activo
                    ) VALUES (
                        :id_producto, :nombre_variante, :id_color, :id_talla, :id_genero, :id_modelo_playera,
                        :stock_actual, :stock_minimo, :costo_unitario, :precio_venta, TRUE
                    )";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id_producto' => $data['id_producto'],
                ':nombre_variante' => $data['nombre_variante'],
                ':id_color' => $data['id_color'],
                ':id_talla' => $data['id_talla'],
                ':id_genero' => $data['id_genero'],
                ':id_modelo_playera' => $data['id_modelo_playera'],
                ':stock_actual' => $data['stock_actual'],
                ':stock_minimo' => $data['stock_minimo'],
                ':costo_unitario' => $data['costo_unitario'],
                ':precio_venta' => $data['precio_venta']
            ]);
        } catch (PDOException $e) {
            error_log("Error al crear variante de playera: " . $e->getMessage());
            return false;
        }
    }

    /** Obtener variante por ID */
    public function obtenerVariantePlayeraPorId($id) {
    $sql = "SELECT 
        pv.id_variante,
        pv.nombre_variante,
        pv.stock_actual,
        pv.stock_minimo,
        pv.costo_unitario,
        pv.precio_venta,
        c.nombre_color,
        t.nombre_talla,
        g.nombre_genero,
        m.nombre_modelo,
        p.tipo_producto
    FROM Playeras_Variantes pv
    JOIN Colores c ON pv.id_color = c.id_color
    JOIN Tallas t ON pv.id_talla = t.id_talla
    JOIN Generos g ON pv.id_genero = g.id_genero
    JOIN Modelos_Playera m ON pv.id_modelo_playera = m.id_modelo_playera
    JOIN Productos p ON pv.id_producto = p.id_producto
    WHERE pv.id_variante = :id AND pv.activo = TRUE";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    /** Actualizar stock y precios de una variante */
    public function actualizarVariantePlayera($data) {
        try {
            $sql = "UPDATE Playeras_Variantes SET
                        stock_actual = :stock_actual,
                        stock_minimo = :stock_minimo,
                        costo_unitario = :costo_unitario,
                        precio_venta = :precio_venta
                    WHERE id_variante = :id_variante";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':stock_actual' => $data['stock_actual'],
                ':stock_minimo' => $data['stock_minimo'],
                ':costo_unitario' => $data['costo_unitario'],
                ':precio_venta' => $data['precio_venta'],
                ':id_variante' => $data['id_variante']
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar variante de playera: " . $e->getMessage());
            return false;
        }
    }

    /** Eliminar (baja lógica) variante */
    public function eliminarVariantePlayera($id) {
        try {
            $stmt = $this->db->prepare("UPDATE Playeras_Variantes SET activo = FALSE WHERE id_variante = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar variante de playera: " . $e->getMessage());
            return false;
        }
    }
    
    /** ===========================
     *  MÉTODOS PARA VINILOS
     * =========================== */

    /** Obtener todas las variantes de vinilos */
    public function obtenerVariantesVinilos() {
        $sql = "SELECT 
                    vv.id_variante,
                    vv.tipo_adhesivo,
                    vv.acabado,
                    vv.dimensiones,
                    vv.stock_actual,
                    vv.precio_venta,
                    p.tipo_producto
                FROM Vinilos_Variantes vv
                JOIN Productos p ON vv.id_producto = p.id_producto
                WHERE vv.activo = TRUE";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Crear nueva variante de vinilo */
    public function crearVarianteVinilo($data) {
    $sql = "INSERT INTO Vinilos_Variantes (
    id_producto, tipo_adhesivo, acabado, dimensiones, id_color,
    stock_actual, precio_venta, activo
) VALUES (
    :id_producto, :tipo_adhesivo, :acabado, :dimensiones, :id_color,
    :stock_actual, :precio_venta, TRUE
)";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute($data);
}

    /** Obtener variante de vinilo por ID */
    public function obtenerVarianteViniloPorId($id) {
    $sql = "SELECT 
        vv.id_variante,
        vv.tipo_adhesivo,
        vv.acabado,
        vv.dimensiones,
        vv.stock_actual,
        vv.precio_venta,
        c.nombre_color,
        p.tipo_producto
    FROM Vinilos_Variantes vv
    JOIN Productos p ON vv.id_producto = p.id_producto
    LEFT JOIN Colores c ON vv.id_color = c.id_color
    WHERE vv.id_variante = :id AND vv.activo = TRUE";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Actualizar datos de vinilo (stock y precio) */
    public function actualizarVarianteVinilo($data) {
        try {
            $sql = "UPDATE Vinilos_Variantes SET
                        stock_actual = :stock_actual,
                        precio_venta = :precio_venta
                    WHERE id_variante = :id_variante";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':stock_actual' => $data['stock_actual'],
                ':precio_venta' => $data['precio_venta'],
                ':id_variante' => $data['id_variante']
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar variante de vinilo: " . $e->getMessage());
            return false;
        }
    }

    /** Eliminar (baja lógica) variante de vinilo */
    public function eliminarVarianteVinilo($id) {
        try {
            $stmt = $this->db->prepare("UPDATE Vinilos_Variantes SET activo = FALSE WHERE id_variante = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar variante de vinilo: " . $e->getMessage());
            return false;
        }
    }

    /** ===========================
     *  MÉTODOS PARA LONAS
     * =========================== */

    /** Obtener todas las variantes de lonas */
    public function obtenerVariantesLonas() {
        $sql = "SELECT 
                    lv.id_variante,
                    lv.tipo_lona,
                    lv.acabado,
                    lv.dimensiones,
                    lv.stock_actual,
                    lv.precio_venta,
                    c.nombre_color,
                    p.tipo_producto
                FROM Lonas_Variantes lv
                JOIN Colores c ON lv.id_color = c.id_color
                JOIN Productos p ON lv.id_producto = p.id_producto
                WHERE lv.activo = TRUE";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Crear nueva variante de lona */
    public function crearVarianteLona($data) {
    try {
        $sql = "INSERT INTO Lonas_Variantes (
            id_producto, tipo_lona, id_color, acabado, dimensiones,
            stock_actual, precio_venta, activo
        ) VALUES (
            :id_producto, :tipo_lona, :id_color, :acabado, :dimensiones,
            :stock_actual, :precio_venta, TRUE
        )";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_producto' => $data['id_producto'],
            ':tipo_lona' => $data['tipo_lona'],
            ':id_color' => $data['id_color'],
            ':acabado' => $data['acabado'],
            ':dimensiones' => $data['dimensiones'],
            ':stock_actual' => $data['stock_actual'],
            ':precio_venta' => $data['precio_venta']
        ]);
    } catch (PDOException $e) {
        error_log("Error al crear variante de lona: " . $e->getMessage());
        return false;
    }
}

    /** Obtener variante de lona por ID */
    public function obtenerVarianteLonaPorId($id) {
        $sql = "SELECT * FROM Lonas_Variantes WHERE id_variante = :id AND activo = TRUE";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Actualizar datos de lona (stock y precio) */
    public function actualizarVarianteLona($data) {
        try {
            $sql = "UPDATE Lonas_Variantes SET
                        stock_actual = :stock_actual,
                        precio_venta = :precio_venta
                    WHERE id_variante = :id_variante";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':stock_actual' => $data['stock_actual'],
                ':precio_venta' => $data['precio_venta'],
                ':id_variante' => $data['id_variante']
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar variante de lona: " . $e->getMessage());
            return false;
        }
    }

    /** Eliminar (baja lógica) variante de lona */
    public function eliminarVarianteLona($id) {
        try {
            $stmt = $this->db->prepare("UPDATE Lonas_Variantes SET activo = FALSE WHERE id_variante = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar variante de lona: " . $e->getMessage());
            return false;
        }
    }

    /** ===========================
     *  MÉTODOS DE BÚSQUEDA
     * =========================== */

    /** Buscar variantes de playeras por texto */
    public function buscarPlayeras($q) {
    $sql = "SELECT
        pv.id_variante,
        pv.nombre_variante,
        pv.stock_actual,
        pv.stock_minimo,
        pv.precio_venta,
        pv.costo_unitario,
        c.nombre_color,
        t.nombre_talla,
        g.nombre_genero,
        m.nombre_modelo
    FROM Playeras_Variantes pv
    JOIN Colores c ON pv.id_color = c.id_color
    JOIN Tallas t ON pv.id_talla = t.id_talla
    JOIN Generos g ON pv.id_genero = g.id_genero
    JOIN Modelos_Playera m ON pv.id_modelo_playera = m.id_modelo_playera
    WHERE pv.activo = TRUE AND (
        pv.nombre_variante ILIKE :q OR
        c.nombre_color ILIKE :q OR
        t.nombre_talla ILIKE :q OR
        g.nombre_genero ILIKE :q OR
        m.nombre_modelo ILIKE :q
    )";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':q' => "%$q%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /** Buscar variantes de vinilos por texto */
    public function buscarVinilos($q) {
    $sql = "SELECT 
        vv.id_variante,
        vv.tipo_adhesivo,
        vv.acabado,
        vv.dimensiones,
        vv.stock_actual,
        vv.precio_venta,
        c.nombre_color
    FROM Vinilos_Variantes vv
    LEFT JOIN Colores c ON vv.id_color = c.id_color
    WHERE vv.activo = TRUE AND (
        vv.tipo_adhesivo LIKE :q OR
        vv.acabado LIKE :q OR
        vv.dimensiones LIKE :q OR
        c.nombre_color LIKE :q
    )";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':q' => "%$q%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Buscar variantes de lonas por texto */
    public function buscarLonas($q) {
        $sql = "SELECT 
                    lv.id_variante,
                    lv.tipo_lona,
                    lv.acabado,
                    lv.dimensiones,
                    lv.stock_actual,
                    lv.precio_venta,
                    c.nombre_color
                FROM Lonas_Variantes lv
                JOIN Colores c ON lv.id_color = c.id_color
                WHERE lv.activo = TRUE AND (
                    lv.tipo_lona LIKE :q OR
                    lv.acabado LIKE :q OR
                    lv.dimensiones LIKE :q OR
                    c.nombre_color LIKE :q
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':q' => "%$q%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ===========================
     *  ALERTAS DE STOCK MÍNIMO
     * =========================== */

    /** Obtener alertas de stock mínimo para todas las categorías */
    public function obtenerAlertasStockMinimo() {
        $alertas = [];

        // Playeras: stock_actual <= stock_minimo
        $sqlPlayeras = "SELECT nombre_variante AS nombre, stock_actual, stock_minimo, 'Playera' AS tipo_producto
                        FROM Playeras_Variantes
                        WHERE activo = TRUE AND stock_actual <= stock_minimo";
        $alertas = array_merge($alertas, $this->db->query($sqlPlayeras)->fetchAll(PDO::FETCH_ASSOC));

        // Lonas: stock_actual <= stock_minimo
        $sqlLonas = "SELECT tipo_lona AS nombre, stock_actual, stock_minimo, 'Lona' AS tipo_producto
                     FROM Lonas_Variantes
                     WHERE activo = TRUE AND stock_actual <= stock_minimo";
        $alertas = array_merge($alertas, $this->db->query($sqlLonas)->fetchAll(PDO::FETCH_ASSOC));

        // Vinilos: alerta si stock_actual = 0 (no tienen stock mínimo)
        $sqlVinilos = "SELECT CONCAT(tipo_adhesivo, ' ', dimensiones) AS nombre, stock_actual, 0 AS stock_minimo, 'Vinilo' AS tipo_producto
                       FROM Vinilos_Variantes
                       WHERE activo = TRUE AND stock_actual = 0";
        $alertas = array_merge($alertas, $this->db->query($sqlVinilos)->fetchAll(PDO::FETCH_ASSOC));

        return $alertas;
    }

    /** ===========================
     *  TOTALES POR CATEGORÍA
     * =========================== */

    public function obtenerTotalesPorCategoria() {
        $totales = [];

        $sqlPlayeras = "SELECT COUNT(*) AS variantes, COALESCE(SUM(stock_actual),0) AS stock
                        FROM Playeras_Variantes WHERE activo = TRUE";
        $totales['Playeras'] = $this->db->query($sqlPlayeras)->fetch(PDO::FETCH_ASSOC);

        $sqlLonas = "SELECT COUNT(*) AS variantes, COALESCE(SUM(stock_actual),0) AS stock
                     FROM Lonas_Variantes WHERE activo = TRUE";
        $totales['Lonas'] = $this->db->query($sqlLonas)->fetch(PDO::FETCH_ASSOC);

        $sqlVinilos = "SELECT COUNT(*) AS variantes, COALESCE(SUM(stock_actual),0) AS stock
                       FROM Vinilos_Variantes WHERE activo = TRUE";
        $totales['Vinilos'] = $this->db->query($sqlVinilos)->fetch(PDO::FETCH_ASSOC);

        return $totales;
    }

    // ===========================
// MÉTODOS PARA VENTAS
// ===========================

// Registrar encabezado de venta
public function registrarVenta($id_usuario, $total_venta) {
    $sql = "INSERT INTO ventas (id_usuario, total_venta) VALUES (:id_usuario, :total_venta)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':total_venta' => $total_venta
    ]);
    return $this->db->lastInsertId(); // Devuelve el ID de la venta registrada
}

// Registrar detalle de venta
public function registrarDetalleVenta($id_venta, $items) {
    $sql = "INSERT INTO detalle_ventas (
        id_venta, id_variante, tipo_producto, cantidad, precio_unitario, subtotal
    ) VALUES (
        :id_venta, :id_variante, :tipo_producto, :cantidad, :precio_unitario, :subtotal
    )";
    $stmt = $this->db->prepare($sql);

    foreach ($items as $item) {
        $stmt->execute([
            ':id_venta' => $id_venta,
            ':id_variante' => $item['id_variante'],
            ':tipo_producto' => $item['tipo_producto'],
            ':cantidad' => $item['cantidad'],
            ':precio_unitario' => $item['precio_unitario'],
            ':subtotal' => $item['subtotal']
        ]);
    }
}

// Actualizar stock por venta
public function actualizarStockPorVenta($tipo_producto, $id_variante, $cantidad) {
    $tabla = $this->getTablaPorTipo($tipo_producto);
    $sql = "UPDATE $tabla SET stock_actual = stock_actual - :cantidad WHERE id_variante = :id_variante";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':cantidad' => $cantidad,
        ':id_variante' => $id_variante
    ]);
}

// Registrar movimiento de salida
public function registrarMovimientoSalida($id_usuario, $id_variante, $cantidad) {
    $sql = "INSERT INTO movimientos_inventario (
        id_tipo_movimiento, id_usuario, id_variante, cantidad
    ) VALUES (
        2, :id_usuario, :id_variante, :cantidad
    )";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':id_variante' => $id_variante,
        ':cantidad' => $cantidad
    ]);
}

// Utilidad interna para obtener tabla según tipo
private function getTablaPorTipo($tipo_producto) {
    switch (strtolower($tipo_producto)) {
        case 'playera': return 'Playeras_Variantes';
        case 'vinilo': return 'Vinilos_Variantes';
        case 'lona': return 'Lonas_Variantes';
        default: throw new Exception("Tipo de producto no válido: $tipo_producto");
    }
}

// Registrar encabezado de compra
public function registrarCompra($id_usuario, $proveedor, $total_compra) {
    $sql = "INSERT INTO compras (id_usuario, proveedor, total_compra) VALUES (:id_usuario, :proveedor, :total_compra)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':proveedor' => $proveedor,
        ':total_compra' => $total_compra
    ]);
    return $this->db->lastInsertId();
}

// Registrar detalle de compra
public function registrarDetalleCompra($id_compra, $items) {
    $sql = "INSERT INTO detalle_compras (id_compra, id_variante, tipo_producto, cantidad, precio_unitario, subtotal)
            VALUES (:id_compra, :id_variante, :tipo_producto, :cantidad, :precio_unitario, :subtotal)";
    $stmt = $this->db->prepare($sql);
    foreach ($items as $item) {
        $stmt->execute([
            ':id_compra' => $id_compra,
            ':id_variante' => $item['id_variante'],
            ':tipo_producto' => $item['tipo_producto'],
            ':cantidad' => $item['cantidad'],
            ':precio_unitario' => $item['precio_unitario'],
            ':subtotal' => $item['subtotal']
        ]);
    }
}

// Actualizar stock por compra
public function actualizarStockPorCompra($tipo_producto, $id_variante, $cantidad) {
    $tabla = $this->getTablaPorTipo($tipo_producto);
    $sql = "UPDATE $tabla SET stock_actual = stock_actual + :cantidad WHERE id_variante = :id_variante";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':cantidad' => $cantidad,
        ':id_variante' => $id_variante
    ]);
}

// Registrar movimiento de entrada
public function registrarMovimientoEntrada($id_usuario, $id_variante, $cantidad) {
    $sql = "INSERT INTO movimientos_inventario (id_tipo_movimiento, id_usuario, id_variante, cantidad)
            VALUES (1, :id_usuario, :id_variante, :cantidad)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_usuario' => $id_usuario,
        ':id_variante' => $id_variante,
        ':cantidad' => $cantidad
    ]);
}

// Obtener ticket de compra
public function obtenerTicketCompra($id_compra) {
    $sql = "SELECT c.id_compra, c.proveedor, c.total_compra, c.fecha, u.nombre_usuario,
                   dc.id_variante, dc.tipo_producto, dc.cantidad, dc.precio_unitario, dc.subtotal
            FROM compras c
            JOIN usuarios u ON c.id_usuario = u.id_usuario
            JOIN detalle_compras dc ON c.id_compra = dc.id_compra
            WHERE c.id_compra = :id_compra";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id_compra' => $id_compra]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>