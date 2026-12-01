<?php
// Auditar curso: métricas, contenido publicado y seguimiento de estudiantes
require_once '../config/conexion.php';
requiere_rol('admin');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$r = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $id");
$curso = mysqli_fetch_assoc($r);
if (!$curso) {
    set_mensaje('danger', 'Curso no encontrado.');
    redirigir('admin/cursos.php');
}

$lecciones = mysqli_query($conexion, "SELECT l.*, (SELECT COUNT(*) FROM lecciones_vistas lv WHERE lv.leccion_id = l.id) AS vistas
                                      FROM lecciones l WHERE l.curso_id = $id ORDER BY l.orden");
$preguntas = mysqli_query($conexion, "SELECT * FROM preguntas WHERE curso_id = $id");
$estudiantes = mysqli_query($conexion, "SELECT u.id, u.nombre, u.email, i.fecha_inscripcion, i.completado, i.nota_final,
                                        (SELECT COUNT(*) FROM intentos_examen ie WHERE ie.usuario_id = u.id AND ie.curso_id = $id) AS intentos
                                        FROM inscripciones i INNER JOIN usuarios u ON u.id = i.usuario_id
                                        WHERE i.curso_id = $id ORDER BY i.fecha_inscripcion DESC");

$r = mysqli_query($conexion, "SELECT COUNT(*) AS total, SUM(aprobado) AS aprobados, ROUND(AVG(nota),1) AS promedio, MAX(nota) AS maxima, MIN(nota) AS minima
                              FROM intentos_examen WHERE curso_id = $id");
$m = mysqli_fetch_assoc($r);
$inscritos = mysqli_num_rows($estudiantes);
$total_lecciones = mysqli_num_rows($lecciones);
$total_preguntas = mysqli_num_rows($preguntas);

// Advertencias de auditoría (revisión de contenido)
$alertas = [];
if ($total_lecciones == 0) $alertas[] = 'El curso no tiene lecciones.';
if ($total_preguntas < 3) $alertas[] = 'El examen tiene menos de 3 preguntas.';
$sin_video = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM lecciones WHERE curso_id = $id AND (video_url IS NULL OR video_url = '')"))[0];
if ($sin_video > 0) $alertas[] = "Hay $sin_video lección(es) sin video.";
if ($curso['estado'] == 'borrador') $alertas[] = 'El curso está en borrador, los estudiantes no lo ven en el catálogo.';

$titulo_pagina = 'Auditar: ' . $curso['titulo'];
include '../includes/header.php';
$letras = ['A' => 'opcion_a', 'B' => 'opcion_b', 'C' => 'opcion_c', 'D' => 'opcion_d'];
?>

<a href="cursos.php" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Volver a cursos</a>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0"><i class="bi bi-clipboard-data"></i> Auditoría: <?= e($curso['titulo']) ?></h2>
    <div>
        <span class="badge <?= $curso['estado'] == 'publicado' ? 'bg-success' : 'bg-warning text-dark' ?> fs-6"><?= e($curso['estado']) ?></span>
        <form method="POST" action="cursos.php" class="d-inline">
            <input type="hidden" name="cambiar_estado" value="<?= $id ?>">
            <button class="btn btn-sm btn-outline-secondary"><?= $curso['estado'] == 'publicado' ? 'Pasar a borrador' : 'Publicar' ?></button>
        </form>
    </div>
</div>

<!-- Métricas -->
<div class="row g-3 mb-4">
    <?php
    $met = [
        ['Inscritos', $inscritos, 'bi-people', 'bg-primary'],
        ['Lecciones', $total_lecciones, 'bi-collection-play', 'bg-info'],
        ['Preguntas', $total_preguntas, 'bi-question-circle', 'bg-secondary'],
        ['Intentos de examen', (int)$m['total'], 'bi-ui-checks', 'bg-dark'],
        ['Promedio', $m['promedio'] !== null ? $m['promedio'] . '%' : '-', 'bi-graph-up', 'bg-success'],
        ['Aprobados (intentos)', (int)$m['aprobados'], 'bi-award', 'bg-warning'],
    ];
    foreach ($met as $t): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card tarjeta-stat shadow-sm p-3 h-100">
                <div class="icono <?= $t[3] ?> mb-2"><i class="bi <?= $t[2] ?>"></i></div>
                <div class="fs-4 fw-bold"><?= $t[1] ?></div>
                <div class="small text-muted"><?= $t[0] ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($alertas): ?>
    <div class="alert alert-warning"><strong><i class="bi bi-exclamation-triangle"></i> Observaciones de la auditoría:</strong>
        <ul class="mb-0"><?php foreach ($alertas as $a) echo '<li>' . e($a) . '</li>'; ?></ul>
    </div>
<?php else: ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> El curso cumple con los requisitos de contenido.</div>
<?php endif; ?>

<!-- Pestañas -->
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabEstudiantes">Estudiantes</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLecciones">Contenido publicado</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabExamen">Examen</button></li>
</ul>
<div class="tab-content bg-white shadow-sm p-3 mb-4">
    <div class="tab-pane fade show active" id="tabEstudiantes">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Estudiante</th><th>Inscripción</th><th>Progreso</th><th>Intentos</th><th>Estado</th><th>Nota</th></tr></thead>
                <tbody>
                <?php if ($inscritos == 0): ?><tr><td colspan="6" class="text-muted">No hay estudiantes inscritos.</td></tr><?php endif; ?>
                <?php while ($s = mysqli_fetch_assoc($estudiantes)):
                    $p = progreso_curso($conexion, $s['id'], $id); ?>
                    <tr>
                        <td><?= e($s['nombre']) ?><br><small class="text-muted"><?= e($s['email']) ?></small></td>
                        <td><?= fecha_corta($s['fecha_inscripcion']) ?></td>
                        <td style="min-width:140px;">
                            <div class="progress" style="height:8px;"><div class="progress-bar <?= color_progreso($p['porcentaje']) ?>" style="width:<?= $p['porcentaje'] ?>%"></div></div>
                            <small><?= $p['porcentaje'] ?>% (<?= $p['vistas'] ?>/<?= $p['total_lecciones'] ?> lecciones)</small>
                        </td>
                        <td><?= $s['intentos'] ?></td>
                        <td><?= $s['completado'] ? '<span class="badge bg-success">Aprobado</span>' : '<span class="badge bg-info text-dark">En curso</span>' ?></td>
                        <td><?= $s['nota_final'] !== null ? e($s['nota_final']) . '%' : '-' ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-pane fade" id="tabLecciones">
        <div class="accordion" id="acordeonLecciones">
            <?php while ($l = mysqli_fetch_assoc($lecciones)): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lec<?= $l['id'] ?>">
                            Lección <?= $l['orden'] ?>: <?= e($l['titulo']) ?>
                            <span class="badge bg-secondary ms-2"><?= $l['vistas'] ?> vistas</span>
                            <?php if ($l['video_url']): ?><i class="bi bi-youtube text-danger ms-2"></i><?php endif; ?>
                        </button>
                    </h2>
                    <div id="lec<?= $l['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#acordeonLecciones">
                        <div class="accordion-body">
                            <div class="contenido-leccion small"><?= e($l['contenido']) ?></div>
                            <?php if ($l['video_url']): ?><p class="mt-2 mb-0 small"><i class="bi bi-link-45deg"></i> <a href="<?= e($l['video_url']) ?>" target="_blank"><?= e($l['video_url']) ?></a></p><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="tab-pane fade" id="tabExamen">
        <?php $n = 1; while ($q = mysqli_fetch_assoc($preguntas)): ?>
            <div class="mb-3">
                <strong><?= $n++ ?>. <?= e($q['pregunta']) ?></strong>
                <ul class="list-unstyled ms-3 small mb-0">
                    <?php foreach ($letras as $le => $campo): ?>
                        <li class="<?= $q['correcta'] == $le ? 'text-success fw-bold' : '' ?>"><?= $le ?>) <?= e($q[$campo]) ?> <?= $q['correcta'] == $le ? '✔' : '' ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<form method="POST" action="cursos.php" onsubmit="return confirm('¿Eliminar este curso definitivamente?');" class="text-end">
    <input type="hidden" name="eliminar" value="<?= $id ?>">
    <button class="btn btn-danger"><i class="bi bi-trash"></i> Eliminar curso</button>
</form>

<?php include '../includes/footer.php'; ?>
