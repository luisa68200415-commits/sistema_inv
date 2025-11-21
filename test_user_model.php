<?php
require_once 'app/Models/UserModel.php';

$userModel = new UserModel();

// Datos de prueba
$nombre = "Luis";
$apellidos = "Tenorio";
$correo = "luis@example.com";
$password = "123456";
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 1. Verificar si el correo ya existe
if ($userModel->correoExiste($correo)) {
    echo "❌ El correo ya está registrado.<br>";
} else {
    // 2. Registrar nuevo usuario
    $registrado = $userModel->registrarUsuario($nombre, $apellidos, $correo, $password_hash);
    if ($registrado) {
        echo "✅ Usuario registrado correctamente.<br>";
    } else {
        echo "❌ Error al registrar usuario.<br>";
    }
}

// 3. Obtener usuario por correo
$usuario = $userModel->obtenerUsuarioPorCorreo($correo);
if ($usuario) {
    echo "✅ Usuario encontrado: " . $usuario['nombre'] . " " . $usuario['apellidos'] . "<br>";
} else {
    echo "❌ Usuario no encontrado.<br>";
}
?>