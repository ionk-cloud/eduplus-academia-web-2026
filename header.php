<?php
// Cabecera común de todas las páginas.
// Antes de incluirla se puede definir $titulo_pagina
if (!isset($titulo_pagina)) $titulo_pagina = 'Inicio';
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina) ?> | <?= NOMBRE_ACADEMIA ?></title>
    <!-- Bootstrap 5 y Bootstrap Icons por CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/estilos.css" rel="stylesheet">
</head>
<body>

<!-- ================= BARRA SUPERIOR ================= -->
<nav class="navbar navbar-dark barra-superior sticky-top">
    <div class="container-fluid">
        <!-- Menú hamburguesa (izquierda) -->
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-hamburguesa" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-label="Abrir menú">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php">
                <i class="bi bi-mortarboard-fill"></i> <?= NOMBRE_ACADEMIA ?>
            </a>
        </div>

        <!-- Perfil de usuario (derecha) -->
        <div class="dropdown">
            <?php if (esta_logueado()): ?>
                <button class="btn btn-perfil dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <span class="avatar"><?= e(mb_strtoupper(mb_substr($_SESSION['nombre'], 0, 1))) ?></span>
                    <span class="d-none d-md-inline"><?= e($_SESSION['nombre']) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li class="dropdown-header">
                        <?= e($_SESSION['email']) ?><br>
                        <span class="badge <?= es_admin() ? 'bg-danger' : 'bg-primary' ?>"><?= es_admin() ? 'Administrador' : 'Estudiante' ?></span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>perfil.php"><i class="bi bi-person"></i> Ver perfil</a></li>
                    <?php if (es_estudiante()): ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>historial.php"><i class="bi bi-award"></i> Mis certificados</a></li>
                    <?php else: ?>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/index.php"><i class="bi bi-speedometer2"></i> Panel de administración</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
                </ul>
            <?php else: ?>
                <button class="btn btn-perfil dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>login.php"><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</a></li>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>registro.php"><i class="bi bi-person-plus"></i> Crear cuenta</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ================= MENÚ LATERAL (SIDEBAR) ================= -->
<div class="offcanvas offcanvas-start menu-lateral" tabindex="-1" id="menuLateral">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title"><i class="bi bi-mortarboard-fill"></i> <?= NOMBRE_ACADEMIA ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <p class="titulo-seccion">General</p>
        <a href="<?= BASE_URL ?>index.php" class="<?= $pagina_actual == 'index.php' && !es_admin() ? 'activo' : '' ?>"><i class="bi bi-house"></i> Inicio</a>
        <a href="<?= BASE_URL ?>index.php#catalogo"><i class="bi bi-grid"></i> Catálogo de cursos</a>

        <?php if (es_estudiante()): ?>
            <p class="titulo-seccion">Mi aprendizaje</p>
            <a href="<?= BASE_URL ?>mis_cursos.php" class="<?= $pagina_actual == 'mis_cursos.php' ? 'activo' : '' ?>"><i class="bi bi-journal-bookmark"></i> Mi panel / Mis cursos</a>
            <a href="<?= BASE_URL ?>historial.php" class="<?= $pagina_actual == 'historial.php' ? 'activo' : '' ?>"><i class="bi bi-award"></i> Historial y certificados</a>
            <a href="<?= BASE_URL ?>perfil.php" class="<?= $pagina_actual == 'perfil.php' ? 'activo' : '' ?>"><i class="bi bi-person"></i> Mi perfil</a>
        <?php endif; ?>

        <?php if (es_admin()): ?>
            <p class="titulo-seccion">Administración</p>
            <a href="<?= BASE_URL ?>admin/index.php"><i class="bi bi-speedometer2"></i> Panel y métricas</a>
            <a href="<?= BASE_URL ?>admin/cursos.php"><i class="bi bi-collection"></i> Gestionar cursos</a>
            <a href="<?= BASE_URL ?>admin/agregar_curso.php"><i class="bi bi-plus-circle"></i> Agregar curso</a>
            <a href="<?= BASE_URL ?>admin/estudiantes.php"><i class="bi bi-people"></i> Estudiantes</a>
        <?php endif; ?>

        <p class="titulo-seccion">Cuenta</p>
        <?php if (esta_logueado()): ?>
            <a href="<?= BASE_URL ?>logout.php" class="text-danger-emphasis"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>login.php"><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</a>
            <a href="<?= BASE_URL ?>registro.php"><i class="bi bi-person-plus"></i> Registrarse</a>
        <?php endif; ?>
    </div>
</div>

<main class="contenido-principal">
<div class="container py-4">
<?php mostrar_mensaje(); ?>
