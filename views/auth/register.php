<?php require_once __DIR__ . '/../../app/Core/helpers.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="/css/login.css"> <!-- Usamos el mismo CSS -->
</head>
<body>
<div class="login-container">
    <div class="login-box">
        <img src="/img/logo.jpeg" alt="Logo" class="logo">
        <h1>Registro de Usuario</h1>
<?php mostrarMensaje('error'); ?>
<?php mostrarMensaje('success'); ?>

<form action="/register" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Apellido paterno:</label>
    <input type="text" name="apellido_paterno" required>

    <label>Apellido materno:</label>
    <input type="text" name="apellido_materno">

    <label>Correo:</label>
    <input type="email" name="correo" required>

    <label>Teléfono:</label>
    <input type="tel" name="telefono" pattern="[0-9]{10}" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required autocomplete="new-password">

    <label>Rol:</label>
    <select name="id_rol">
        <option value="1">Administrador</option>
        <option value="2" selected>Usuario</option>
    </select>

    <button type="submit">Registrarse</button>
</form>

<p>¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></p>
    </div>
</div>
</body>
</html>