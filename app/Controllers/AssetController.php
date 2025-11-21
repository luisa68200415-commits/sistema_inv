<?php
require_once __DIR__ . '/../Core/validaciones.php';
require_once __DIR__ . '/../Core/funciones.php';
require_once __DIR__ . '/../Models/AssetModel.php';

class AssetController {
    private $assetModel;

    public function __construct() {
        verificarSesion();
        $this->assetModel = new AssetModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Mostrar listado de activos */
    public function indexActivos() {
        verificarRol(1); // Solo admin
        $activos = $this->assetModel->obtenerActivos();
        require_once __DIR__ . '/../../views/assets/index_activo.php';
    }

    /** Mostrar formulario para crear activo */
    public function createActivo() {
        verificarRol(1);
        $categorias = $this->assetModel->obtenerCategorias();
        $estados = $this->assetModel->obtenerEstados();
        require_once __DIR__ . '/../../views/assets/create_activo.php';
    }

    /** Procesar creación de activo */
    public function storeActivo() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/assets/create', 'error', 'Token CSRF inválido.');
            }

            // Validaciones
            if (!validarTexto($_POST['nombre_activo'], 100) ||
                !validarEntero($_POST['id_categoria']) ||
                !validarEntero($_POST['id_estado_activo']) ||
                !validarTexto($_POST['ubicacion'], 150) ||
                !validarFecha($_POST['fecha_adquisicion'])) {
                redirigirConMensaje('/assets/create', 'error', 'Datos inválidos.');
            }

            $data = [
                'nombre_activo' => limpiarEntrada($_POST['nombre_activo']),
                'id_categoria' => $_POST['id_categoria'],
                'id_estado' => $_POST['id_estado_activo'],
                'ubicacion' => limpiarEntrada($_POST['ubicacion']),
                'fecha_adquisicion' => $_POST['fecha_adquisicion'],
                'fecha_fuera_servicio' => !empty($_POST['fecha_fuera_servicio']) ? $_POST['fecha_fuera_servicio'] : null
            ];

            $resultado = $this->assetModel->crearActivo($data);
            redirigirConMensaje('/assets', $resultado ? 'success' : 'error', $resultado ? 'Activo registrado correctamente.' : 'Error al registrar el activo.');
        }
    }

    /** Mostrar formulario para editar activo */
    public function editActivo($id_activo) {
        verificarRol(1);
        $activo = $this->assetModel->obtenerActivoPorId($id_activo);
        if (!$activo) {
            redirigirConMensaje('/assets', 'error', 'Activo no encontrado.');
        }
        $categorias = $this->assetModel->obtenerCategorias();
        $estados = $this->assetModel->obtenerEstados();
        require_once __DIR__ . '/../../views/assets/edit_activo.php';
    }

    /** Procesar actualización de activo */
    public function updateActivo() {
        verificarRol(1);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/assets', 'error', 'Token CSRF inválido.');
            }

            if (!validarEntero($_POST['id_estado'])) {
                redirigirConMensaje('/assets', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_activo' => $_POST['id_activo'],
                'id_estado' => $_POST['id_estado'],
                'fecha_adquisicion' => $_POST['fecha_adquisicion'],
                'fecha_fuera_servicio' => $_POST['fecha_fuera_servicio']
            ];

            $resultado = $this->assetModel->actualizarActivo($data);
            redirigirConMensaje('/assets', $resultado ? 'success' : 'error', $resultado ? 'Activo actualizado correctamente.' : 'Error al actualizar el activo.');
        }
    }

    /** Eliminar activo (baja lógica) */
    public function deleteActivo($id_activo) {
        verificarRol(1);
        $resultado = $this->assetModel->eliminarActivo($id_activo);
        redirigirConMensaje('/assets', $resultado ? 'success' : 'error', $resultado ? 'Activo eliminado correctamente.' : 'Error al eliminar el activo.');
    }
}
?>