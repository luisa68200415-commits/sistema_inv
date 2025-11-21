<?php
function verificarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!isset($_SESSION['id_usuario']) && $uri !== '/login' && $uri !== '/register') {
        header("Location: /login");
        exit;
    }
}

if (!function_exists('verificarRol')) {
    function verificarRol($rolRequerido) {
        verificarSesion();
        if (!isset($_SESSION['id_rol']) || $_SESSION['id_rol'] != $rolRequerido) {
            $_SESSION['error'] = "Acceso denegado.";
            header("Location: /home");
            exit;
        }
    }
}
?>