
<?php
// public/index.php
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/InventoryController.php';
require_once __DIR__ . '/../app/Controllers/AssetController.php';
require_once __DIR__ . '/../app/Core/middlewares.php';
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/validaciones.php';


// Normalizar URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($uri, '/public') === 0) {
    $uri = str_replace('/public', '', $uri);
}

// Instancias de controladores
$authController = new AuthController();
$inventoryController = new InventoryController();
$assetsController = new AssetController();

switch ($uri) {
    case '/':
        header("Location: /login");
        exit;
        break;

    // LOGIN & REGISTRO
    case '/login':
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['id_usuario'])) {
            header("Location: /home");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login();
        } else {
            $authController->mostrarLogin();
        }
        break;

    case '/register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->registrar();
        } else {
            $authController->mostrarRegistro();
        }
        break;

    case '/logout':
        $authController->logout();
        break;

    // DASHBOARD
    case '/home':
        verificarSesion();
        $inventoryController->mostrarDashboard();
        break;

    // INVENTARIO PLAYERAS
    case '/inventory': 
        $inventoryController->mostrarPlayeras(); 
        break;

    case '/inventory/create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inventoryController->crearVariantePlayera();
        } else {
            // Vista para formulario de creación
            require_once __DIR__ . '/../views/inventory/create.php';
        }
        break;

    case '/inventory/edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inventoryController->actualizarVariantePlayera();
        } else {
            $inventoryController->editarVariantePlayera($_GET['id'] ?? null);
        }
        break;

    case '/inventory/delete':
        if (isset($_GET['id'])) {
            $inventoryController->eliminarVariantePlayera($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de variante no especificado.";
            header("Location: /inventory");
        }
        break;

    case '/inventory/search':
        $inventoryController->buscarPlayeras();
        break;

    // INVENTARIO VINILOS
    case '/inventory/vinilos':
        verificarSesion();
        $inventoryController->mostrarVinilos();
        break;

    case '/inventory/create-vinilo':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $inventoryController->crearVarianteVinilo();
    } else {
        $inventoryController->mostrarFormularioVinilo(); // ✅ Llama al método del controlador
    }
    break;

    case '/inventory/edit-vinilo':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inventoryController->actualizarVarianteVinilo();
        } else {
            $inventoryController->editarVarianteVinilo($_GET['id'] ?? null);
        }
        break;

    case '/inventory/delete-vinilo':
        if (isset($_GET['id'])) {
            $inventoryController->eliminarVarianteVinilo($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de variante no especificado.";
            header("Location: /inventory/vinilos");
        }
        break;

    case '/inventory/search-vinilos':
        $inventoryController->buscarVinilos();
        break;

    // INVENTARIO LONAS
    case '/inventory/lonas':
        verificarSesion();
        $inventoryController->mostrarLonas();
        break;

    case '/inventory/create-lona':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inventoryController->crearVarianteLona();
        } else {
            require_once __DIR__ . '/../views/inventory/create_lona.php';
        }
        break;

    case '/inventory/edit-lona':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $inventoryController->actualizarVarianteLona();
        } else {
            $inventoryController->editarVarianteLona($_GET['id'] ?? null);
        }
        break;

    case '/inventory/delete-lona':
        if (isset($_GET['id'])) {
            $inventoryController->eliminarVarianteLona($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de variante no especificado.";
            header("Location: /inventory/lonas");
        }
        break;

    case '/inventory/search-lonas':
        $inventoryController->buscarLonas();
        break;

    // USUARIOS
    case '/users':
        require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        $usuarioController->indexUsuarios();
        break;

    case '/users/create':
        require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuarioController->storeUsuario();
        } else {
            $usuarioController->createUsuario();
        }
        break;

    case '/users/edit':
        require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        if (isset($_GET['id'])) {
            $usuarioController->editUsuario($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de usuario no especificado.";
            header("Location: /users");
        }
        break;

    case '/users/update':
        require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuarioController->updateUsuario();
        }
        break;

    case '/users/delete':
        require_once __DIR__ . '/../app/Controllers/UsuarioController.php';
        $usuarioController = new UsuarioController();
        if (isset($_GET['id'])) {
            $usuarioController->deleteUsuario($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de usuario no especificado.";
            header("Location: /users");
        }
        break;

    // ACTIVOS
    case '/assets':
        $assetsController->indexActivos();
        break;

    case '/assets/create':
        $assetsController->createActivo();
        break;

    case '/assets/store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assetsController->storeActivo();
        }
        break;

    case '/assets/edit':
        if (isset($_GET['id'])) {
            $assetsController->editActivo($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de activo no especificado.";
            header("Location: /assets");
        }
        break;

    case '/assets/update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assetsController->updateActivo();
        }
        break;

    case '/assets/delete':
        if (isset($_GET['id'])) {
            $assetsController->deleteActivo($_GET['id']);
        } else {
            $_SESSION['error'] = "ID de activo no especificado.";
            header("Location: /assets");
        }
        break;

    // MI CUENTA
    case '/mi-cuenta':
        require_once __DIR__ . '/../app/Controllers/CuentaController.php';
        $controller = new CuentaController();
        $controller->mostrarCuenta();
        break;

    case '/mi-cuenta/editar':
        require_once __DIR__ . '/../app/Controllers/CuentaController.php';
        $controller = new CuentaController();
        $controller->actualizarDatos();
        break;

    case '/mi-cuenta/agregar-contacto':
        require_once __DIR__ . '/../app/Controllers/CuentaController.php';
        $controller = new CuentaController();
        $controller->agregarContacto();
        break;

    case '/mi-cuenta/eliminar-contacto':
        require_once __DIR__ . '/../app/Controllers/CuentaController.php';
        $controller = new CuentaController();
        $controller->eliminarContacto();
        break;

    default:
        http_response_code(404);
        echo "Página no encontrada";
        break;

    case '/ventas':
    $inventoryController->mostrarFormularioVenta();
    break;

case '/ventas/registrar':
    $inventoryController->procesarVenta();
    break;

case '/ventas/ticket':
    $inventoryController->mostrarTicketVenta($_GET['id']);
    break;

case '/compras':
    $inventoryController->mostrarFormularioCompra();
    break;

case '/compras/registrar':
    $inventoryController->procesarCompra();
    break;

case '/compras/resumen':
    $inventoryController->mostrarResumenCompra($_GET['id']);
    break;   
    
case '/ajax/variantes':
    $inventoryController->obtenerVariantesAjax();
    break;
    case '/ventas':
    $ventasController = new VentasController();
    $ventasController->mostrarFormularioVenta();
    break;

case '/ventas/procesar':
    $ventasController = new VentasController();
    $ventasController->procesarVenta();
    break;

case '/ventas/ticket':
    $ventasController = new VentasController();
    $ventasController->mostrarTicketVenta($_GET['id'] ?? null);
    break;

case '/ajax/variantes': 
    $inventoryController->obtenerVariantesAjax();
     break;    
}
?>