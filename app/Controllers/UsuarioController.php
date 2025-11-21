<?php
require_once __DIR__ . '/../Core/validaciones.php';
require_once __DIR__ . '/../Core/funciones.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        verificarSesion();
        verificarRol(1); // Solo administradores
        $this->usuarioModel = new UsuarioModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Mostrar listado de usuarios */
    public function indexUsuarios() {
        $usuarios = $this->usuarioModel->obtenerUsuarios();
        require_once __DIR__ . '/../../views/users/index_usuario.php';
    }

    /** Mostrar formulario de creación */
    public function createUsuario() {
        $roles = $this->usuarioModel->obtenerRoles();
        require_once __DIR__ . '/../../views/users/create_usuario.php';
    }

    /** Procesar creación de usuario */
    public function storeUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/users/create', 'error', 'Token CSRF inválido.');
            }

            if (!validarTexto($_POST['nombre'], 50) ||
                !validarTexto($_POST['apellido_paterno'], 50) ||
                !validarTexto($_POST['apellido_materno'], 50) ||
                !validarEmail($_POST['correo']) ||
                !validarTexto($_POST['telefono'], 15) ||
                empty($_POST['password']) ||
                !validarEntero($_POST['id_rol'])) {
                redirigirConMensaje('/users/create', 'error', 'Datos inválidos.');
            }

            if ($this->usuarioModel->correoExiste($_POST['correo'])) {
                redirigirConMensaje('/users/create', 'error', 'El correo ya está registrado.');
            }

            $data = [
                'nombre' => limpiarEntrada($_POST['nombre']),
                'apellido_paterno' => limpiarEntrada($_POST['apellido_paterno']),
                'apellido_materno' => limpiarEntrada($_POST['apellido_materno']),
                'correo' => limpiarEntrada($_POST['correo']),
                'telefono' => limpiarEntrada($_POST['telefono']),
                'password' => $_POST['password'],
                'id_rol' => $_POST['id_rol']
            ];

            $resultado = $this->usuarioModel->registrarUsuario($data);
            redirigirConMensaje('/users', $resultado ? 'success' : 'error', $resultado ? 'Usuario registrado correctamente.' : 'Error al registrar el usuario.');
        }
    }

    /** Mostrar formulario de edición */
    public function editUsuario($id_usuario) {
        $usuario = $this->usuarioModel->obtenerUsuarioPorId($id_usuario);
        if (!$usuario) {
            redirigirConMensaje('/users', 'error', 'Usuario no encontrado.');
        }
        $roles = $this->usuarioModel->obtenerRoles();
        $contactos = $this->usuarioModel->obtenerContactosSecundarios($id_usuario);
        require_once __DIR__ . '/../../views/users/edit_usuario.php';
    }

    /** Procesar actualización */
    public function updateUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/users', 'error', 'Token CSRF inválido.');
            }

            if (!validarTexto($_POST['nombre'], 50) ||
                !validarTexto($_POST['apellido_paterno'], 50) ||
                !validarTexto($_POST['apellido_materno'], 50) ||
                !validarEmail($_POST['correo']) ||
                !validarTexto($_POST['telefono'], 15) ||
                !validarEntero($_POST['id_rol'])) {
                redirigirConMensaje('/users', 'error', 'Datos inválidos.');
            }

            $data = [
                'id_usuario' => $_POST['id_usuario'],
                'nombre' => limpiarEntrada($_POST['nombre']),
                'apellido_paterno' => limpiarEntrada($_POST['apellido_paterno']),
                'apellido_materno' => limpiarEntrada($_POST['apellido_materno']),
                'correo' => limpiarEntrada($_POST['correo']),
                'telefono' => limpiarEntrada($_POST['telefono']),
                'id_rol' => $_POST['id_rol']
            ];

            $resultado = $this->usuarioModel->actualizarUsuario($data);
            redirigirConMensaje('/users', $resultado ? 'success' : 'error', $resultado ? 'Usuario actualizado correctamente.' : 'Error al actualizar el usuario.');
        }
    }

    /** Baja lógica */
    public function deleteUsuario($id_usuario) {
        $resultado = $this->usuarioModel->desactivarUsuario($id_usuario);
        redirigirConMensaje('/users', $resultado ? 'success' : 'error', $resultado ? 'Usuario dado de baja correctamente.' : 'Error al dar de baja el usuario.');
    }

    /** Agregar contacto secundario */
    public function agregarContacto() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarTexto($_POST['tipo_contacto'], 20) || !validarTexto($_POST['valor_contacto'], 50)) {
                redirigirConMensaje('/users/edit?id=' . $_POST['id_usuario'], 'error', 'Datos inválidos.');
            }

            $resultado = $this->usuarioModel->agregarContactoSecundario($_POST['id_usuario'], $_POST['tipo_contacto'], $_POST['valor_contacto']);
            redirigirConMensaje('/users/edit?id=' . $_POST['id_usuario'], $resultado ? 'success' : 'error', $resultado ? 'Contacto agregado correctamente.' : 'Error al agregar contacto.');
        }
    }

    /** Eliminar contacto secundario */
    public function eliminarContacto($id_contacto, $id_usuario) {
        $resultado = $this->usuarioModel->eliminarContactoSecundario($id_contacto);
        redirigirConMensaje('/users/edit?id=' . $id_usuario, $resultado ? 'success' : 'error', $resultado ? 'Contacto eliminado correctamente.' : 'Error al eliminar contacto.');
    }
}
?>