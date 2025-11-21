<?php require_once __DIR__ . '/../../app/Core/helpers.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="/css/login.css">
</head>
<body>
<div class="login-container">
    <div class="login-box">
        <img src="/img/logo.jpeg" alt="Logo" class="logo">
        <h1>Iniciar Sesión</h1>
<?php mostrarMensajes('error'); ?>
<?php mostrarMensajes('success'); ?>

<form action="/login" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generarTokenCSRF(), ENT_QUOTES, 'UTF-8') ?>">
    
    <label>Correo:</label>
    <input type="email" name="correo" required>
    
    <label>Contraseña:</label>
    <input type="password" name="password" required autocomplete="new-password">
    
    <button type="submit">Iniciar Sesión</button>
</form>

<p>¿No tienes cuenta? <a href="/register">Regístrate</a></p>
    </div>
</div>
</body>
</html>