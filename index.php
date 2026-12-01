<?php
// Panel de administración: métricas generales
require_once '../config/conexion.php';
requiere_rol('admin');
$titulo_pagina = 'Panel de administración';

function contar($conexion, $sql) {
    $r = mysqli_query($conexion, $sql);
    $f = mysqli_fetch_row($r);
    return $f[0] !== null ? $f[0] : 0;
}

$total_cursos       = contar($conexion, "SELECT COUNT(*) FROM cursos");
$cursos_publicados  = contar($conexion, "SELECT COUNT(*) FROM cursos WHERE estado = 'publicado'");
$total_estudiantes  = contar($conexion, "SELECT COUNT(*) FROM usuarios WHERE rol = 'estudiante'");
$total_inscripciones = contar($conexion, "SELECT COUNT(*) FROM inscripciones");
$total_certificados = contar($conexion, "SELECT COUNT(*) FROM certificados");
$promedio_notas     = round(contar($conexion, "SELECT AVG(nota) FROM intentos_examen"), 1);
$tasa_aprobacion    = $total_inscripciones > 0 ? round(contar($conexion, "SELECT COUNT(*) FROM inscripciones WHERE completado = 1") / $total_inscripciones * 100) : 0;

// Resumen por curso
$resumen = mysqli_query($conexion, "SELECT c.id, c.titulo, c.estado,
    (SELECT COUNT(*) FROM inscripciones i WHERE i.curso_id = c.id) AS inscritos,
    (SELECT COUNT(*) FROM inscripciones i WHERE i.curso_id = c.id AND i.completado = 1) AS aprobados,
    (SELECT ROUND(AVG(nota),1) FROM intentos_examen ie WHERE ie.curso_id = c.id) AS promedio
    FROM cursos c ORDER BY inscritos DESC");

// Últimas actividades
$ultimos = mysqli_query($conexion, "SELECT u.nombre, c.titulo, i.fecha_inscripcion FROM inscripciones i
    INNER JOIN usuarios u ON u.id = i.usuario_id INNER JOIN cursos c ON c.id = i.curso_id
    ORDER BY i.fecha_inscripcion DESC LIMIT 6");

include '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="mb-0"><i class="bi bi-speedometer2"></i> Panel de administración</h2>
        <p class="text-muted mb-0">Resumen general de la academia</p>
    </div>
    <div class="d-flex gap-2">
        <a href="agregar_curso.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Agregar curso</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $tarjetas = [
        ['Cursos (publicados)', $total_cursos . ' (' . $cursos_publicados . ')', 'bi-collection', 'bg-primary'],
        ['Estudiantes', $total_estudiantes, 'bi-people', 'bg-info'],
        ['Inscripciones', $total_inscripciones, 'bi-pencil-square', 'bg-secondary'],
        ['Certificados emitidos', $total_certificados, 'bi-award', 'bg-warning'],
        ['Promedio de exámenes', $promedio_notas . '%', 'bi-graph-up', 'bg-success'],
        ['Tasa de aprobación', $tasa_aprobacion . '%', 'bi-patch-check', 'bg-danger'],
    ];
    foreach ($tarjetas as $t): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card tarjeta-stat shadow-sm p-3 h-100">
                <div class="icono <?= $t[3] ?> mb-2"><i class="bi <?= $t[2] ?>"></i></div>
                <div class="fs-4 fw-bold"><?= $t[1] ?></div>
                <div class="small text-muted"><?= $t[0] ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Estado de los cursos</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light"><tr><th>Curso</th><th>Estado</th><th>Inscritos</th><th>Aprobados</th><th>Promedio</th><th></th></tr></thead>
                    <tbody>
                    <?php while ($c = mysqli_fetch_assoc($resumen)):
                        $tasa = $c['inscritos'] > 0 ? round($c['aprobados'] / $c['inscritos'] * 100) : 0; ?>
                        <tr>
                            <td><?= e($c['titulo']) ?>
                                <div class="progress mt-1" style="height:5px;" title="Tasa de aprobación"><div class="progress-bar bg-success" style="width:<?= $tasa ?>%"></div></div>
                            </td>
                            <td><span class="badge <?= $c['estado'] == 'publicado' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= e($c['estado']) ?></span></td>
                            <td><?= $c['inscritos'] ?></td>
                            <td><?= $c['aprobados'] ?></td>
                            <td><?= $c['promedio'] !== null ? $c['promedio'] . '%' : '-' ?></td>
                            <td><a href="auditar_curso.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-clipboard-data"></i> Auditar</a></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Últimas inscripciones</div>
            <ul class="list-group list-group-flush">
                <?php while ($u = mysqli_fetch_assoc($ultimos)): ?>
                    <li class="list-group-item small">
                        <strong><?= e($u['nombre']) ?></strong> se inscribió en <em><?= e($u['titulo']) ?></em>
                        <br><span class="text-muted"><?= fecha_corta($u['fecha_inscripcion']) ?></span>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
