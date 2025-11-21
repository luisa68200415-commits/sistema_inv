<!-- layout.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Sistema de Inventario' ?></title>
    <link rel="stylesheet" href="/css/inventario.css">
    <link rel="stylesheet" href="/css/tablas.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="icon" href="/img/favicon.ico">
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="/img/logo.jpeg" alt="Logo">
            <span>Inventario</span>
        </div>
        <ul class="sidebar-menu">
    <li><a href="/home"><i class="fa-solid fa-house"></i> Dashboard</a></li>
    <li><a href="/inventory"><i class="fa-solid fa-shirt"></i> Playeras</a></li>
    <li><a href="/inventory/vinilos"><i class="fa-solid fa-scroll"></i> Vinilos</a></li>
    <li><a href="/inventory/lonas"><i class="fa-solid fa-rectangle-ad"></i> Lonas</a></li>
    <li><a href="/assets"><i class="fa-solid fa-screwdriver-wrench"></i> Activos</a></li>
    <li><a href="/users"><i class="fa-solid fa-users"></i> Usuarios</a></li>
    <li><a href="/ventas"><i class="fa-solid fa-dollar-sign"></i> Ventas</a></li>
    <li><a href="/compras"><i class="fa-solid fa-cart-shopping"></i> Compras</a></li>

    <!-- Nuevo apartado Mi Cuenta -->
    <li><a href="/mi-cuenta"><i class="fa-solid fa-user"></i> Mi Cuenta</a></li>

    <li><a href="/logout"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
</ul>


    </aside>

    <!-- Contenido principal -->
    <main class="main-content">
        <nav class="topbar">
            <h3><?= $titulo ?? '' ?></h3>
            <?php if(isset($boton)){ echo $boton; } ?>
            <div class="buscador">
            <input type="text" id="searchInput" placeholder="Buscar...">
            <button id="searchBtn"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
            <div id="searchResults" class="resultados"></div>
        </nav>
        <!-- layout.php -->
        <section class="contenido">
            <?php if (isset($contenido)) { require_once $contenido; } ?>
        </section>