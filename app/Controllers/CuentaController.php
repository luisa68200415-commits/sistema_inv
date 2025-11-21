<?php
require_once __DIR__ . '/../Core/validaciones.php';
require_once __DIR__ . '/../Core/funciones.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class CuentaController {
    private $usuarioModel;

    public function __construct() {
        verificarSesion();
        $this->usuarioModel = new UsuarioModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Mostrar datos de la cuenta */
    public function mostrarCuenta() {
        $id_usuario = $_SESSION['id_usuario'];
        $usuario = $this->usuarioModel->obtenerUsuarioPorId($id_usuario);
        $contactos = $this->usuarioModel->obtenerContactosSecundarios($id_usuario);
        require_once __DIR__ . '/../../views/users/mi_cuenta.php';
    }

    /** Actualizar datos personales */
    public function actualizarDatos() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/mi-cuenta', 'error', 'Token CSRF inválido.');
            }

            if (!validarTexto($_POST['nombre'], 50) ||
                !validarEmail($_POST['correo']) ||
                !validarTexto($_POST['telefono'], 15)) {
                redirigirConMensaje('/mi-cuenta', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_usuario' => $_SESSION['id_usuario'],
                'nombre' => limpiarEntrada($_POST['nombre']),
                'apellido_paterno' => limpiarEntrada($_POST['apellido_paterno']),
                'apellido_materno' => limpiarEntrada($_POST['apellido_materno']),
                'correo' => limpiarEntrada($_POST['correo']),
                'telefono' => limpiarEntrada($_POST['telefono']),
                'id_rol' => $_SESSION['id_rol'] // No se cambia aquí
            ];

            $resultado = $this->usuarioModel->actualizarUsuario($data);
            redirigirConMensaje('/mi-cuenta', $resultado ? 'success' : 'error', $resultado ? 'Datos actualizados correctamente.' : 'Error al actualizar los datos.');
        }
    }

    /** Cambiar contraseña */
    public function cambiarPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/mi-cuenta', 'error', 'Token CSRF inválido.');
            }

            $actual = $_POST['password_actual'];
            $nueva = $_POST['password_nueva'];

            if (empty($actual) || empty($nueva)) {
                redirigirConMensaje('/mi-cuenta', 'error', 'Debes llenar todos los campos.');
            }

            $usuario = $this->usuarioModel->obtenerUsuarioPorId($_SESSION['id_usuario']);

            if (!$usuario || !password_verify($actual, $usuario['password_hash'])) {
                redirigirConMensaje('/mi-cuenta', 'error', 'La contraseña actual es incorrecta.');
            }

            $resultado = $this->usuarioModel->actualizarPassword($_SESSION['id_usuario'], $nueva);
            redirigirConMensaje('/mi-cuenta', $resultado ? 'success' : 'error', $resultado ? 'Contraseña actualizada correctamente.' : 'Error al actualizar la contraseña.');
        }
    }

    /** Agregar contacto secundario */
    public function agregarContacto() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarTexto($_POST['tipo_contacto'], 20) || !validarTexto($_POST['valor_contacto'], 50)) {
                redirigirConMensaje('/mi-cuenta', 'error', 'Datos inválidos.');
            }

            $resultado = $this->usuarioModel->agregarContactoSecundario($_SESSION['id_usuario'], $_POST['tipo_contacto'], $_POST['valor_contacto']);
            redirigirConMensaje('/mi-cuenta', $resultado ? 'success' : 'error', $resultado ? 'Contacto agregado correctamente.' : 'Error al agregar contacto.');
        }
    }

    /** Eliminar contacto secundario */
    public function eliminarContacto() {
        if (isset($_GET['id'])) {
            $resultado = $this->usuarioModel->eliminarContactoSecundario($_GET['id']);
            redirigirConMensaje('/mi-cuenta', $resultado ? 'success' : 'error', $resultado ? 'Contacto eliminado correctamente.' : 'Error al eliminar contacto.');
        }
    }
}
?>