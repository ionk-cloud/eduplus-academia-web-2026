<?php
// Vista de clases: lista de lecciones + contenido + video
require_once 'config/conexion.php';
requiere_rol('estudiante');

$uid      = (int)$_SESSION['usuario_id'];
$curso_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!esta_inscrito($conexion, $uid, $curso_id)) {
    set_mensaje('warning', 'Primero debes inscribirte en el curso.');
    redirigir('curso_detalle.php?id=' . $curso_id);
}

$r = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $curso_id");
$curso = mysqli_fetch_assoc($r);

// Marcar lección como vista
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['leccion_vista'])) {
    $lid = (int)$_POST['leccion_vista'];
    mysqli_query($conexion, "INSERT IGNORE INTO lecciones_vistas (usuario_id, leccion_id) VALUES ($uid, $lid)");

    // Buscar la siguiente lección
    $r = mysqli_query($conexion, "SELECT l2.id FROM lecciones l1
                                  INNER JOIN lecciones l2 ON l2.curso_id = l1.curso_id AND l2.orden > l1.orden
                                  WHERE l1.id = $lid ORDER BY l2.orden LIMIT 1");
    $sig = mysqli_fetch_assoc($r);
    if ($sig) {
        redirigir("curso.php?id=$curso_id&leccion=" . $sig['id']);
    }
    set_mensaje('success', '¡Terminaste todas las lecciones! Ya puedes presentar el examen final.');
    redirigir("curso.php?id=$curso_id&leccion=$lid");
}

// Traer lecciones y cuáles ya vio
$lecciones = [];
$r = mysqli_query($conexion, "SELECT l.*, IF(lv.leccion_id IS NULL, 0, 1) AS vista
                              FROM lecciones l
                              LEFT JOIN lecciones_vistas lv ON lv.leccion_id = l.id AND lv.usuario_id = $uid
                              WHERE l.curso_id = $curso_id ORDER BY l.orden");
while ($fila = mysqli_fetch_assoc($r)) $lecciones[] = $fila;

// Lección actual: la que viene por GET o la primera sin ver
$actual = null;
$leccion_id = isset($_GET['leccion']) ? (int)$_GET['leccion'] : 0;
foreach ($lecciones as $l) {
    if ($l['id'] == $leccion_id) $actual = $l;
}
if (!$actual) {
    foreach ($lecciones as $l) {
        if (!$l['vista']) { $actual = $l; break; }
    }
}
if (!$actual && count($lecciones) > 0) $actual = $lecciones[0];

$p = progreso_curso($conexion, $uid, $curso_id);
$puede_examen = $p['vistas'] >= $p['total_lecciones'];

$titulo_pagina = $curso['titulo'];
include 'includes/header.php';
?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <a href="mis_cursos.php" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Mis cursos</a>
                <h3 class="mb-0"><?= e($curso['titulo']) ?></h3>
            </div>
            <div style="min-width: 260px;">
                <div class="d-flex justify-content-between small"><span>Progreso del curso</span><strong><?= $p['porcentaje'] ?>%</strong></div>
                <div class="progress" style="height: 12px;">
                    <div class="progress-bar progress-bar-striped <?= color_progreso($p['porcentaje']) ?>" style="width: <?= $p['porcentaje'] ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Lista de lecciones -->
    <div class="col-lg-4 order-2 order-lg-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Lecciones (<?= $p['vistas'] ?>/<?= $p['total_lecciones'] ?>)</div>
            <div class="list-group list-group-flush lista-lecciones">
                <?php foreach ($lecciones as $l): ?>
                    <a href="curso.php?id=<?= $curso_id ?>&leccion=<?= $l['id'] ?>"
                       class="list-group-item list-group-item-action <?= $actual && $actual['id'] == $l['id'] ? 'activa' : '' ?>">
                        <?php if ($l['vista']): ?>
                            <i class="bi bi-check-circle-fill text-success"></i>
                        <?php else: ?>
                            <i class="bi bi-circle text-muted"></i>
                        <?php endif; ?>
                        <?= $l['orden'] ?>. <?= e($l['titulo']) ?>
                    </a>
                <?php endforeach; ?>

                <?php if ($p['aprobado']): ?>
                    <a href="examen.php?id=<?= $curso_id ?>" class="list-group-item list-group-item-success"><i class="bi bi-trophy-fill"></i> Examen final (aprobado)</a>
                <?php elseif ($puede_examen): ?>
                    <a href="examen.php?id=<?= $curso_id ?>" class="list-group-item list-group-item-primary fw-bold"><i class="bi bi-ui-checks"></i> Presentar examen final</a>
                <?php else: ?>
                    <span class="list-group-item text-muted"><i class="bi bi-lock-fill"></i> Examen final (termina las lecciones)</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Contenido de la lección -->
    <div class="col-lg-8 order-1 order-lg-2">
        <?php if (!$actual): ?>
            <div class="alert alert-info">Este curso todavía no tiene lecciones.</div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <span class="badge bg-primary mb-2">Lección <?= $actual['orden'] ?> de <?= count($lecciones) ?></span>
                    <h4><?= e($actual['titulo']) ?></h4>

                    <?php $vid = youtube_id($actual['video_url']); if ($vid): ?>
                        <div class="video-contenedor my-3">
                            <iframe src="https://www.youtube.com/embed/<?= e($vid) ?>" title="Video de la lección"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>

                    <h6 class="mt-3"><i class="bi bi-book"></i> Contenido teórico</h6>
                    <div class="contenido-leccion"><?= e($actual['contenido']) ?></div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <?php if ($actual['vista']): ?>
                            <span class="text-success"><i class="bi bi-check2-all"></i> Lección completada</span>
                        <?php else: ?>
                            <span class="text-muted small">Marca la lección al terminar de estudiarla.</span>
                        <?php endif; ?>
                        <form method="POST" class="mb-0">
                            <input type="hidden" name="leccion_vista" value="<?= $actual['id'] ?>">
                            <button class="btn btn-primary">
                                <?= $actual['vista'] ? 'Siguiente lección' : 'Marcar como completada' ?> <i class="bi bi-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
