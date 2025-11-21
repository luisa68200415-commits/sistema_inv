<?php
require_once __DIR__ . '/../Core/validaciones.php';
require_once __DIR__ . '/../Core/funciones.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usuarioModel = new UsuarioModel();
    }

    /** Mostrar formulario de login */
    public function mostrarLogin() {
        require_once __DIR__ . '/../../views/auth/login.php';
    }

    /** Mostrar formulario de registro */
    public function mostrarRegistro() {
        require_once __DIR__ . '/../../views/auth/register.php';
    }

    /** Procesar registro */
    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/register', 'error', 'Token CSRF inválido.');
            }

            // Validaciones
            if (!validarTexto($_POST['nombre'], 50) ||
                !validarTexto($_POST['apellido_paterno'], 50) ||
                !validarTexto($_POST['apellido_materno'], 50) ||
                !validarEmail($_POST['correo']) ||
                !validarTexto($_POST['telefono'], 15) ||
                empty($_POST['password']) ||
                !validarEntero($_POST['id_rol'])) {
                redirigirConMensaje('/register', 'error', 'Datos inválidos.');
            }

            if ($this->usuarioModel->correoExiste($_POST['correo'])) {
                redirigirConMensaje('/register', 'error', 'El correo ya está registrado.');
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
            redirigirConMensaje('/login', $resultado ? 'success' : 'error', $resultado ? 'Registro exitoso. Inicia sesión.' : 'Error al registrar el usuario.');
        }
    }

    /** Procesar login */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validarCSRF($_POST['csrf_token'])) {
                redirigirConMensaje('/login', 'error', 'Token CSRF inválido.');
            }

            $correo = limpiarEntrada($_POST['correo']);
            $password = $_POST['password'];

            if (!validarEmail($correo) || empty($password)) {
                redirigirConMensaje('/login', 'error', 'Credenciales inválidas.');
            }

            $usuario = $this->usuarioModel->obtenerUsuarioPorCorreo($correo);

            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['id_rol'] = $usuario['id_rol'];
                $_SESSION['nombre'] = $usuario['nombre'];
                redirigirConMensaje('/home', 'success', 'Bienvenido, ' . $usuario['nombre']);
            } else {
                redirigirConMensaje('/login', 'error', 'Correo o contraseña incorrectos.');
            }
        }
    }

    /** Cerrar sesión */
    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
?>