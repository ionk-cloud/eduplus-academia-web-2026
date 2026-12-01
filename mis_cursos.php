<?php
// Panel personal del estudiante
require_once 'config/conexion.php';
requiere_rol('estudiante');
$titulo_pagina = 'Mi panel';
$uid = (int)$_SESSION['usuario_id'];

$cursos = mysqli_query($conexion, "SELECT c.*, i.fecha_inscripcion, i.completado, i.nota_final
                                   FROM inscripciones i
                                   INNER JOIN cursos c ON c.id = i.curso_id
                                   WHERE i.usuario_id = $uid
                                   ORDER BY i.completado ASC, i.fecha_inscripcion DESC");

// Estadísticas rápidas
$r = mysqli_query($conexion, "SELECT COUNT(*) AS total, SUM(completado) AS completados FROM inscripciones WHERE usuario_id = $uid");
$stats = mysqli_fetch_assoc($r);
$total_cursos = (int)$stats['total'];
$completados  = (int)$stats['completados'];
$r = mysqli_query($conexion, "SELECT COUNT(*) AS t FROM certificados WHERE usuario_id = $uid");
$total_cert = mysqli_fetch_assoc($r)['t'];

include 'includes/header.php';
?>

<h2 class="mb-1">Hola, <?= e($_SESSION['nombre']) ?> 👋</h2>
<p class="text-muted">Este es tu panel personal. Aquí ves tus cursos inscritos y tu progreso.</p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card tarjeta-stat shadow-sm p-3 d-flex flex-row align-items-center gap-3">
            <div class="icono bg-primary"><i class="bi bi-journal-bookmark"></i></div>
            <div><div class="fs-4 fw-bold"><?= $total_cursos ?></div><div class="small text-muted">Cursos inscritos</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card tarjeta-stat shadow-sm p-3 d-flex flex-row align-items-center gap-3">
            <div class="icono bg-info"><i class="bi bi-hourglass-split"></i></div>
            <div><div class="fs-4 fw-bold"><?= $total_cursos - $completados ?></div><div class="small text-muted">En progreso</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card tarjeta-stat shadow-sm p-3 d-flex flex-row align-items-center gap-3">
            <div class="icono bg-warning"><i class="bi bi-award"></i></div>
            <div><div class="fs-4 fw-bold"><?= $total_cert ?></div><div class="small text-muted">Certificados</div></div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Mis cursos</h4>
    <a href="index.php#catalogo" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus"></i> Inscribirme en otro curso</a>
</div>

<?php if ($total_cursos == 0): ?>
    <div class="alert alert-info">Todavía no estás inscrito en ningún curso. <a href="index.php#catalogo">Explora el catálogo</a>.</div>
<?php endif; ?>

<div class="row g-4">
<?php while ($c = mysqli_fetch_assoc($cursos)):
    $p = progreso_curso($conexion, $uid, $c['id']); ?>
    <div class="col-md-6 col-lg-4">
        <div class="card tarjeta-curso shadow-sm h-100">
            <div class="cabecera-curso" style="background: <?= e($c['color']) ?>; height: 90px; font-size: 2.5rem;">
                <i class="bi <?= e($c['icono']) ?>"></i>
            </div>
            <div class="card-body d-flex flex-column">
                <h5><?= e($c['titulo']) ?></h5>
                <p class="small text-muted mb-2">Inscrito el <?= fecha_corta($c['fecha_inscripcion']) ?></p>
                <div class="d-flex justify-content-between small">
                    <span>Lecciones: <?= $p['vistas'] ?>/<?= $p['total_lecciones'] ?></span>
                    <strong><?= $p['porcentaje'] ?>%</strong>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar <?= color_progreso($p['porcentaje']) ?>" style="width: <?= $p['porcentaje'] ?>%"></div>
                </div>
                <div class="mt-auto">
                    <?php if ($c['completado']): ?>
                        <span class="badge bg-success mb-2"><i class="bi bi-check-circle"></i> Aprobado con <?= e($c['nota_final']) ?>%</span>
                        <div class="d-grid gap-2">
                            <a href="curso.php?id=<?= $c['id'] ?>" class="btn btn-outline-secondary btn-sm">Repasar curso</a>
                            <a href="historial.php" class="btn btn-warning btn-sm"><i class="bi bi-award"></i> Ver certificado</a>
                        </div>
                    <?php else: ?>
                        <a href="curso.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm w-100"><i class="bi bi-play-fill"></i> Continuar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
