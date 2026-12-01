<?php
require_once 'config/conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$r = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $id");
$curso = mysqli_fetch_assoc($r);

// Un estudiante no puede ver cursos en borrador
if (!$curso || ($curso['estado'] != 'publicado' && !es_admin())) {
    set_mensaje('warning', 'El curso no existe o no está disponible.');
    redirigir('index.php');
}

$lecciones = mysqli_query($conexion, "SELECT id, orden, titulo, video_url FROM lecciones WHERE curso_id = $id ORDER BY orden");
$r = mysqli_query($conexion, "SELECT COUNT(*) AS t FROM preguntas WHERE curso_id = $id");
$total_preguntas = mysqli_fetch_assoc($r)['t'];
$r = mysqli_query($conexion, "SELECT COUNT(*) AS t FROM inscripciones WHERE curso_id = $id");
$total_inscritos = mysqli_fetch_assoc($r)['t'];

$inscrito = es_estudiante() && esta_inscrito($conexion, $_SESSION['usuario_id'], $id);

$titulo_pagina = $curso['titulo'];
include 'includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
        <li class="breadcrumb-item"><a href="index.php#catalogo">Cursos</a></li>
        <li class="breadcrumb-item active"><?= e($curso['titulo']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="cabecera-curso" style="background: <?= e($curso['color']) ?>; height: 170px; font-size: 4.5rem;">
                <i class="bi <?= e($curso['icono']) ?>"></i>
            </div>
            <div class="card-body p-4">
                <span class="badge bg-primary"><?= e($curso['categoria']) ?></span>
                <span class="badge bg-secondary"><?= e($curso['nivel']) ?></span>
                <?php if ($curso['estado'] == 'borrador'): ?><span class="badge bg-warning text-dark">Borrador</span><?php endif; ?>
                <h2 class="mt-2"><?= e($curso['titulo']) ?></h2>
                <p class="text-muted"><?= nl2br(e($curso['descripcion'])) ?></p>

                <h5 class="mt-4">Contenido del curso</h5>
                <ul class="list-group">
                    <?php while ($l = mysqli_fetch_assoc($lecciones)): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><strong>Lección <?= $l['orden'] ?>:</strong> <?= e($l['titulo']) ?></span>
                            <?php if ($l['video_url']): ?><i class="bi bi-youtube text-danger" title="Incluye video"></i><?php endif; ?>
                        </li>
                    <?php endwhile; ?>
                    <li class="list-group-item list-group-item-light d-flex justify-content-between">
                        <span><strong>Examen final</strong> (<?= $total_preguntas ?> preguntas)</span>
                        <i class="bi bi-ui-checks text-primary"></i>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-clock"></i> Duración: <strong><?= e($curso['duracion']) ?></strong></li>
                    <li class="mb-2"><i class="bi bi-people"></i> Estudiantes inscritos: <strong><?= $total_inscritos ?></strong></li>
                    <li class="mb-2"><i class="bi bi-patch-check"></i> Nota para aprobar: <strong><?= NOTA_APROBATORIA ?>%</strong></li>
                    <li class="mb-2"><i class="bi bi-award"></i> Certificado al aprobar</li>
                </ul>

                <?php if ($inscrito):
                    $p = progreso_curso($conexion, $_SESSION['usuario_id'], $id); ?>
                    <p class="mb-1 small">Tu progreso: <?= $p['porcentaje'] ?>%</p>
                    <div class="progress mb-3"><div class="progress-bar <?= color_progreso($p['porcentaje']) ?>" style="width: <?= $p['porcentaje'] ?>%"></div></div>
                    <a href="curso.php?id=<?= $id ?>" class="btn btn-success w-100"><i class="bi bi-play-fill"></i> Continuar curso</a>
                <?php elseif (es_admin()): ?>
                    <a href="admin/auditar_curso.php?id=<?= $id ?>" class="btn btn-dark w-100"><i class="bi bi-clipboard-data"></i> Auditar curso</a>
                <?php else: ?>
                    <a href="inscribirse.php?id=<?= $id ?>" class="btn btn-primary w-100 btn-lg"><i class="bi bi-pencil-square"></i> Inscribirme</a>
                    <?php if (!esta_logueado()): ?><p class="small text-muted mt-2 mb-0">Necesitas iniciar sesión como estudiante.</p><?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
