<?php
function mostrarMensajes() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $tipos = ['success', 'error'];
    foreach ($tipos as $tipo) {
        if (isset($_SESSION[$tipo])) {
            $clase = $tipo === 'success' ? 'alert-success' : 'alert-danger';
            echo "<div class='alert {$clase}' role='alert'>";
            echo htmlspecialchars($_SESSION[$tipo], ENT_QUOTES, 'UTF-8');
            echo "</div>";
            unset($_SESSION[$tipo]);
        }
    }
}

if (!function_exists('mostrarMensaje')) {
    function mostrarMensaje() {
        mostrarMensajes();
    }
}

/**
 * Generar token CSRF
 */
function generarCSRF() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>