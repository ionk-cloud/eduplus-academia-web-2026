<?php
require_once 'config/conexion.php';
$titulo_pagina = 'Inicio';

// Búsqueda y filtro por categoría
$buscar    = isset($_GET['q']) ? trim($_GET['q']) : '';
$categoria = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$sql = "SELECT c.*,
        (SELECT COUNT(*) FROM lecciones l WHERE l.curso_id = c.id) AS total_lecciones,
        (SELECT COUNT(*) FROM inscripciones i WHERE i.curso_id = c.id) AS total_inscritos
        FROM cursos c WHERE c.estado = 'publicado'";
if ($buscar != '') {
    $b = mysqli_real_escape_string($conexion, $buscar);
    $sql .= " AND (c.titulo LIKE '%$b%' OR c.descripcion LIKE '%$b%')";
}
if ($categoria != '') {
    $ca = mysqli_real_escape_string($conexion, $categoria);
    $sql .= " AND c.categoria = '$ca'";
}
$sql .= " ORDER BY c.fecha_creacion DESC";
$cursos = mysqli_query($conexion, $sql);

$categorias = mysqli_query($conexion, "SELECT DISTINCT categoria FROM cursos WHERE estado = 'publicado' ORDER BY categoria");

include 'includes/header.php';
?>

<!-- Portada -->
<section class="portada mb-5">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <h1>Aprende nuevas habilidades a tu ritmo</h1>
            <p class="lead">Cursos con lecciones en video, exámenes interactivos y certificados al aprobar.</p>
            <?php if (!esta_logueado()): ?>
                <a href="registro.php" class="btn btn-light btn-lg me-2"><i class="bi bi-person-plus"></i> Crear cuenta gratis</a>
                <a href="login.php" class="btn btn-outline-light btn-lg">Iniciar sesión</a>
            <?php elseif (es_estudiante()): ?>
                <a href="mis_cursos.php" class="btn btn-light btn-lg"><i class="bi bi-journal-bookmark"></i> Ir a mis cursos</a>
            <?php else: ?>
                <a href="admin/index.php" class="btn btn-light btn-lg"><i class="bi bi-speedometer2"></i> Ir al panel admin</a>
            <?php endif; ?>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <i class="bi bi-laptop" style="font-size: 9rem; opacity: .85;"></i>
        </div>
    </div>
</section>

<!-- Catálogo -->
<section id="catalogo">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h2 class="mb-0"><i class="bi bi-grid"></i> Catálogo de cursos</h2>
        <form class="d-flex gap-2" method="GET" action="index.php#catalogo">
            <select name="cat" class="form-select">
                <option value="">Todas las categorías</option>
                <?php while ($cat = mysqli_fetch_assoc($categorias)): ?>
                    <option value="<?= e($cat['categoria']) ?>" <?= $categoria == $cat['categoria'] ? 'selected' : '' ?>><?= e($cat['categoria']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="q" class="form-control" placeholder="Buscar curso..." value="<?= e($buscar) ?>">
            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="row g-4">
        <?php if (mysqli_num_rows($cursos) == 0): ?>
            <div class="col-12"><div class="alert alert-info">No se encontraron cursos.</div></div>
        <?php endif; ?>

        <?php while ($c = mysqli_fetch_assoc($cursos)):
            $inscrito = es_estudiante() && esta_inscrito($conexion, $_SESSION['usuario_id'], $c['id']);
        ?>
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card tarjeta-curso h-100 shadow-sm">
                <div class="cabecera-curso" style="background: <?= e($c['color']) ?>;">
                    <i class="bi <?= e($c['icono']) ?>"></i>
                </div>
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-light text-dark mb-2 align-self-start"><?= e($c['categoria']) ?> · <?= e($c['nivel']) ?></span>
                    <h5 class="card-title"><?= e($c['titulo']) ?></h5>
                    <p class="card-text small text-muted flex-grow-1"><?= e(mb_strimwidth($c['descripcion'], 0, 110, '...')) ?></p>
                    <p class="small text-muted mb-3">
                        <i class="bi bi-collection-play"></i> <?= $c['total_lecciones'] ?> lecciones ·
                        <i class="bi bi-clock"></i> <?= e($c['duracion']) ?> ·
                        <i class="bi bi-people"></i> <?= $c['total_inscritos'] ?>
                    </p>
                    <div class="d-grid gap-2">
                        <a href="curso_detalle.php?id=<?= $c['id'] ?>" class="btn btn-outline-primary btn-sm">Ver detalles</a>
                        <?php if ($inscrito): ?>
                            <a href="curso.php?id=<?= $c['id'] ?>" class="btn btn-success btn-sm"><i class="bi bi-play-fill"></i> Continuar curso</a>
                        <?php elseif (!es_admin()): ?>
                            <a href="inscribirse.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm"><i class="bi bi-play-fill"></i> Iniciar curso</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Ventajas -->
<section class="row g-4 mt-4 text-center">
    <div class="col-md-4"><div class="card p-4 border-0 shadow-sm h-100"><i class="bi bi-youtube fs-1 text-danger"></i><h5 class="mt-2">Clases en video</h5><p class="small text-muted mb-0">Cada lección tiene teoría y un video explicativo.</p></div></div>
    <div class="col-md-4"><div class="card p-4 border-0 shadow-sm h-100"><i class="bi bi-ui-checks fs-1 text-primary"></i><h5 class="mt-2">Exámenes interactivos</h5><p class="small text-muted mb-0">Ve tu progreso pregunta por pregunta.</p></div></div>
    <div class="col-md-4"><div class="card p-4 border-0 shadow-sm h-100"><i class="bi bi-award fs-1 text-warning"></i><h5 class="mt-2">Certificados</h5><p class="small text-muted mb-0">Descarga tu diploma al aprobar el curso.</p></div></div>
</section>

<?php include 'includes/footer.php'; ?>
