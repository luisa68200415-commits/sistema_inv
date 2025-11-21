<?php
require_once __DIR__ . '/../Core/validaciones.php';
require_once __DIR__ . '/../Core/funciones.php';
require_once __DIR__ . '/../Models/InventoryModel.php';
require_once __DIR__ . '/../Models/VentaModel.php';
require_once __DIR__ . '/../Models/CompraModel.php';

class InventoryController {
    private $inventoryModel;

    public function __construct() {
        verificarSesion();
        $this->inventoryModel = new InventoryModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public function obtenerDatosFormulario() {
    return [
        'colores' => $this->inventoryModel->obtenerColores(),
        'tallas' => $this->inventoryModel->obtenerTallas(),
        'generos' => $this->inventoryModel->obtenerGeneros(),
        'modelos' => $this->inventoryModel->obtenerModelosPlayera()
    ];
}

/** ===========================
 *  PLAYERAS
 * =========================== */
    
public function mostrarPlayeras() {
    verificarRol(1);
    require_once __DIR__ . '/../Core/Database.php';
    $db = new Database();
    $pdo = $db->getConnection();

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

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $variantes = $this->inventoryModel->obtenerVariantesPlayeras();


    require_once __DIR__ . '/../../views/inventory/index.php';
}

private function obtenerVariantesPlayeras() {
    require_once __DIR__ . '/../Core/Database.php';

    try {
        $db = new Database();
        $pdo = $db->getConnection();

        if (!$pdo) {
            throw new Exception("No se pudo conectar a la base de datos.");
        }

        $sql = "SELECT pv.id_variante, p.nombre_producto, pv.stock_actual, pv.stock_minimo,
pv.costo_unitario, pv.precio_venta,
c.nombre_color, t.nombre_talla, g.nombre_genero, m.nombre_modelo
FROM Playeras_Variantes pv
JOIN Productos p ON pv.id_producto = p.id_producto
JOIN Colores c ON pv.id_color = c.id_color
JOIN Tallas t ON pv.id_talla = t.id_talla
JOIN Generos g ON pv.id_genero = g.id_genero
JOIN Modelos_Playera m ON pv.id_modelo_playera = m.id_modelo_playera
WHERE pv.activo = TRUE
ORDER BY pv.id_variante DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        // Puedes cambiar esto por logs o mensajes personalizados
        error_log("Error en obtenerVariantesPlayeras(): " . $e->getMessage());
        return [];
    }
}



    public function crearVariantePlayera() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/inventory/create', 'error', 'Token CSRF inválido.');
            }

            if (!validarTexto($_POST['nombre_variante'], 100) ||
                !validarEntero($_POST['id_color']) ||
                !validarEntero($_POST['id_talla']) ||
                !validarEntero($_POST['id_genero']) ||
                !validarEntero($_POST['id_modelo_playera']) ||
                !validarEntero($_POST['stock_actual']) ||
                !validarEntero($_POST['stock_minimo']) ||
                !validarFloat($_POST['costo_unitario']) ||
                !validarFloat($_POST['precio_venta'])) {
                redirigirConMensaje('/inventory/create', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_producto' => 47,
                'nombre_variante' => limpiarEntrada($_POST['nombre_variante']),
                'id_color' => $_POST['id_color'],
                'id_talla' => $_POST['id_talla'],
                'id_genero' => $_POST['id_genero'],
                'id_modelo_playera' => $_POST['id_modelo_playera'],
                'stock_actual' => $_POST['stock_actual'],
                'stock_minimo' => $_POST['stock_minimo'],
                'costo_unitario' => $_POST['costo_unitario'],
                'precio_venta' => $_POST['precio_venta']
            ];

            $resultado = $this->inventoryModel->crearVariantePlayera($data);
            redirigirConMensaje('/inventory', $resultado ? 'success' : 'error', $resultado ? 'Variante registrada correctamente.' : 'Error al registrar la variante.');
        }
    }

    public function editarVariantePlayera($id) {
        verificarRol(1);
        $variante = $this->inventoryModel->obtenerVariantePlayeraPorId($id);
        if (!$variante) {
            redirigirConMensaje('/inventory', 'error', 'Variante no encontrada.');
        }
        require_once __DIR__ . '/../../views/inventory/edit.php';
    }

    public function actualizarVariantePlayera() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/inventory', 'error', 'Token CSRF inválido.');
            }

            if (!validarEntero($_POST['stock_actual']) ||
                !validarEntero($_POST['stock_minimo']) ||
                !validarFloat($_POST['costo_unitario']) ||
                !validarFloat($_POST['precio_venta'])) {
                redirigirConMensaje('/inventory', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_variante' => $_POST['id_variante'],
                'stock_actual' => $_POST['stock_actual'],
                'stock_minimo' => $_POST['stock_minimo'],
                'costo_unitario' => $_POST['costo_unitario'],
                'precio_venta' => $_POST['precio_venta']
            ];

            $resultado = $this->inventoryModel->actualizarVariantePlayera($data);
            redirigirConMensaje('/inventory', $resultado ? 'success' : 'error', $resultado ? 'Variante actualizada correctamente.' : 'Error al actualizar la variante.');
        }
    }

    public function eliminarVariantePlayera($id) {
        verificarRol(1);
        $resultado = $this->inventoryModel->eliminarVariantePlayera($id);
        redirigirConMensaje('/inventory', $resultado ? 'success' : 'error', $resultado ? 'Variante eliminada correctamente.' : 'Error al eliminar la variante.');
    }

    /** ===========================
     *  VINILOS
     * =========================== */
    public function mostrarVinilos() {
        verificarRol(1);
        $variantes = $this->inventoryModel->obtenerVariantesVinilos();
        require_once __DIR__ . '/../../views/inventory/index_vinilo.php';
    }
    public function mostrarFormularioVinilo() {
    verificarRol(1);
    $productos = $this->inventoryModel->obtenerProductos();
    $colores = $this->inventoryModel->obtenerColores();
    require_once __DIR__ . '/../../views/inventory/create_vinilo.php';
    }
    public function crearVarianteVinilo() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/inventory/create_vinilo', 'error', 'Token CSRF inválido.');
            }

            if (!validarTexto($_POST['tipo_adhesivo'], 50) ||
                !validarTexto($_POST['acabado'], 50) ||
                !validarTexto($_POST['dimensiones'], 50) ||
                !validarEntero($_POST['stock_actual']) ||
                !validarFloat($_POST['precio_venta'])) {
                redirigirConMensaje('/inventory/create_vinilo', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_producto' => $_POST['id_producto'],
                'tipo_adhesivo' => limpiarEntrada($_POST['tipo_adhesivo']),
                'acabado' => limpiarEntrada($_POST['acabado']),
                'dimensiones' => limpiarEntrada($_POST['dimensiones']),
                'id_color' => $_POST['id_color'],
                'stock_actual' => $_POST['stock_actual'],
                'precio_venta' => $_POST['precio_venta']
            ];
            $resultado = $this->inventoryModel->crearVarianteVinilo($data);
            redirigirConMensaje('/inventory/vinilos', $resultado ? 'success' : 'error', $resultado ? 'Variante registrada correctamente.' : 'Error al registrar la variante.');
        }
    }

    public function editarVarianteVinilo($id) {
        verificarRol(1);
        $variante = $this->inventoryModel->obtenerVarianteViniloPorId($id);
        if (!$variante) {
            redirigirConMensaje('/inventory/vinilos', 'error', 'Variante no encontrada.');
        }
        require_once __DIR__ . '/../../views/inventory/edit_vinilo.php';
    }

    public function actualizarVarianteVinilo() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/inventory/vinilos', 'error', 'Token CSRF inválido.');
            }

            if (!validarEntero($_POST['stock_actual']) ||
                !validarFloat($_POST['precio_venta'])) {
                redirigirConMensaje('/inventory/vinilos', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_variante' => $_POST['id_variante'],
                'stock_actual' => $_POST['stock_actual'],
                'precio_venta' => $_POST['precio_venta']
            ];

            $resultado = $this->inventoryModel->actualizarVarianteVinilo($data);
            redirigirConMensaje('/inventory/vinilos', $resultado ? 'success' : 'error', $resultado ? 'Variante actualizada correctamente.' : 'Error al actualizar la variante.');
        }
    }

    public function eliminarVarianteVinilo($id) {
        verificarRol(1);
        $resultado = $this->inventoryModel->eliminarVarianteVinilo($id);
        redirigirConMensaje('/inventory/vinilos', $resultado ? 'success' : 'error', $resultado ? 'Variante eliminada correctamente.' : 'Error al eliminar la variante.');
    }

    /** ===========================
     *  LONAS
     * =========================== */
    public function mostrarLonas() {
    verificarRol(1); // Solo administradores
    $variantes = $this->inventoryModel->obtenerVariantesLonas();
    require_once __DIR__ . '/../../views/inventory/index_lona.php';
}

    public function mostrarFormularioLona() {
    verificarRol(1);
    $productos = $this->inventoryModel->obtenerProductos();
    $colores = $this->inventoryModel->obtenerColores();
    require_once __DIR__ . '/../../views/inventory/create_lona.php';
}

public function crearVarianteLona() {
    verificarRol(1);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'id_producto' => $_POST['id_producto'],
            'tipo_lona' => limpiarEntrada($_POST['tipo_lona']),
            'acabado' => limpiarEntrada($_POST['acabado']),
            'dimensiones' => limpiarEntrada($_POST['dimensiones']),
            'id_color' => $_POST['id_color'],
            'stock_actual' => $_POST['stock_actual'],
            'precio_venta' => $_POST['precio_venta']
        ];
        $resultado = $this->inventoryModel->crearVarianteLona($data);
        redirigirConMensaje('/inventory/lonas', $resultado ? 'success' : 'error', $resultado ? 'Variante registrada correctamente.' : 'Error al registrar la variante.');
    }
}

    public function editarVarianteLona($id) {
        verificarRol(1);
        $variante = $this->inventoryModel->obtenerVarianteLonaPorId($id);
        if (!$variante) {
            redirigirConMensaje('/inventory/lonas', 'error', 'Variante no encontrada.');
        }
        require_once __DIR__ . '/../../views/inventory/edit_lona.php';
    }

    public function actualizarVarianteLona() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/inventory/lonas', 'error', 'Token CSRF inválido.');
            }

            if (!validarEntero($_POST['stock_actual']) ||
                !validarFloat($_POST['precio_venta'])) {
                redirigirConMensaje('/inventory/lonas', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_variante' => $_POST['id_variante'],
                'stock_actual' => $_POST['stock_actual'],
                'precio_venta' => $_POST['precio_venta']
            ];

            $resultado = $this->inventoryModel->actualizarVarianteLona($data);
            redirigirConMensaje('/inventory/lonas', $resultado ? 'success' : 'error', $resultado ? 'Variante actualizada correctamente.' : 'Error al actualizar la variante.');
        }
    }

    public function eliminarVarianteLona($id) {
        verificarRol(1);
        $resultado = $this->inventoryModel->eliminarVarianteLona($id);
        redirigirConMensaje('/inventory/lonas', $resultado ? 'success' : 'error', $resultado ? 'Variante eliminada correctamente.' : 'Error al eliminar la variante.');
    }

    /** ===========================
     *  DASHBOARD Y BÚSQUEDA
     * =========================== */
    public function mostrarDashboard() {
    verificarSesion();
    $ventaModel = new VentaModel();
    $compraModel = new CompraModel();
    $inventarioModel = new InventoryModel();

    $resumenInventario = $inventarioModel->contarProductos();
    $alertasStock = $inventarioModel->contarAlertasStock();
    $totalVentas = $ventaModel->obtenerTotalVentas();
    $totalCompras = $compraModel->obtenerTotalCompras();

    require_once __DIR__ . '/../../views/home.php';
}

    public function buscarPlayeras() {
        $q = $_GET['q'] ?? '';
        $variantes = $this->inventoryModel->buscarPlayeras($q);
        require_once __DIR__ . '/../../views/inventory/tabla_resultados.php';
    }

    public function buscarVinilos() {
        $q = $_GET['q'] ?? '';
        $variantes = $this->inventoryModel->buscarVinilos($q);
        require_once __DIR__ . '/../../views/inventory/tabla_resultados_vinilo.php';
    }

    public function buscarLonas() {
        $q = $_GET['q'] ?? '';
        $variantes = $this->inventoryModel->buscarLonas($q);
        require_once __DIR__ . '/../../views/inventory/tabla_resultados_lona.php';
    }

    // ===========================
// MÉTODOS PARA VENTAS
// ===========================

// Mostrar formulario de venta
public function mostrarFormularioVenta() {
    verificarRol(1);
    // Puedes cargar variantes de todos los tipos si lo deseas
    require_once __DIR__ . '/../Core/helpers.php';
    $playeras = $this->inventoryModel->obtenerVariantesPlayeras();
    $vinilos = $this->inventoryModel->obtenerVariantesVinilos();
    $lonas = $this->inventoryModel->obtenerVariantesLonas();
    require_once __DIR__ . '/../../views/inventory/venta.php';
}

// Procesar venta
public function procesarVenta() {
    verificarRol(1);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_usuario = $_SESSION['id_usuario'];
        $items = $_POST['items']; // array con productos vendidos
        $total_venta = $_POST['total_venta'];

        try {
            // Registrar encabezado
            $id_venta = $this->inventoryModel->registrarVenta($id_usuario, $total_venta);

            // Registrar detalle
            $this->inventoryModel->registrarDetalleVenta($id_venta, $items);

            // Actualizar stock y registrar movimiento
            foreach ($items as $item) {
                $this->inventoryModel->actualizarStockPorVenta($item['tipo_producto'], $item['id_variante'], $item['cantidad']);
                $this->inventoryModel->registrarMovimientoSalida($id_usuario, $item['id_variante'], $item['cantidad']);
            }

            redirigirConMensaje("/ventas/ticket?id=$id_venta", 'success', 'Venta registrada correctamente.');
        } catch (Exception $e) {
            error_log("Error al procesar venta: " . $e->getMessage());
            redirigirConMensaje('/ventas', 'error', 'Error al registrar la venta.');
        }
    }
}

// Mostrar ticket de venta
public function mostrarTicketVenta($id_venta) {
    verificarRol(1);
    $ticket = $this->inventoryModel->obtenerTicketVenta($id_venta); // este método lo definiremos luego
    require_once __DIR__ . '/../../views/inventory/ticket_venta.php';
}
// Mostrar formulario de compra
public function mostrarFormularioCompra() {
    verificarRol(1);
    $playeras = $this->inventoryModel->obtenerVariantesPlayeras();
    $vinilos = $this->inventoryModel->obtenerVariantesVinilos();
    $lonas = $this->inventoryModel->obtenerVariantesLonas();
    require_once __DIR__ . '/../../views/inventory/compra.php';
}

// Procesar compra
public function procesarCompra() {
    verificarRol(1);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_usuario = $_SESSION['id_usuario'];
        $items = $_POST['items']; // array con productos comprados
        $total_compra = $_POST['total_compra'];
        $proveedor = $_POST['proveedor'] ?? 'Desconocido';

        try {
            // Registrar encabezado
            $id_compra = $this->inventoryModel->registrarCompra($id_usuario, $proveedor, $total_compra);
            // Registrar detalle
            $this->inventoryModel->registrarDetalleCompra($id_compra, $items);
            // Actualizar stock y registrar movimiento
            foreach ($items as $item) {
                $this->inventoryModel->actualizarStockPorCompra($item['tipo_producto'], $item['id_variante'], $item['cantidad']);
                $this->inventoryModel->registrarMovimientoEntrada($id_usuario, $item['id_variante'], $item['cantidad']);
            }
            redirigirConMensaje("/compras/ticket?id=$id_compra", 'success', 'Compra registrada correctamente.');
        } catch (Exception $e) {
            error_log("Error al procesar compra: " . $e->getMessage());
            redirigirConMensaje('/compras', 'error', 'Error al registrar la compra.');
        }
    }
}

// Mostrar ticket de compra
public function mostrarTicketCompra($id_compra) {
    verificarRol(1);
    $ticket = $this->inventoryModel->obtenerTicketCompra($id_compra);
    require_once __DIR__ . '/../../views/inventory/ticket_compra.php';
}

public function obtenerVariantesAjax() {
    verificarRol(1);
    header('Content-Type: application/json');
    $tipo = $_GET['tipo'] ?? '';
    $variantes = [];

    switch ($tipo) {
        case 'playera':
            $variantes = $this->inventoryModel->obtenerVariantesPlayeras();
            break;
        case 'vinilo':
            $variantes = $this->inventoryModel->obtenerVariantesVinilos();
            break;
        case 'lona':
            $variantes = $this->inventoryModel->obtenerVariantesLonas();
            break;
    }

    echo json_encode($variantes);
    exit;
}

}
?>