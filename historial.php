<?php
// Historial de cursos y certificados del estudiante
require_once 'config/conexion.php';
requiere_rol('estudiante');
$titulo_pagina = 'Historial y certificados';
$uid = (int)$_SESSION['usuario_id'];

$historial = mysqli_query($conexion, "SELECT c.id, c.titulo, c.categoria, c.icono, c.color, i.fecha_inscripcion, i.completado, i.nota_final, i.fecha_completado,
                                      (SELECT COUNT(*) FROM intentos_examen ie WHERE ie.usuario_id = i.usuario_id AND ie.curso_id = c.id) AS intentos
                                      FROM inscripciones i INNER JOIN cursos c ON c.id = i.curso_id
                                      WHERE i.usuario_id = $uid ORDER BY i.fecha_inscripcion DESC");

$certificados = mysqli_query($conexion, "SELECT ce.*, c.titulo, c.color, c.icono FROM certificados ce
                                         INNER JOIN cursos c ON c.id = ce.curso_id
                                         WHERE ce.usuario_id = $uid ORDER BY ce.fecha_emision DESC");

include 'includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-clock-history"></i> Historial y certificaciones</h2>

<!-- Certificados -->
<h4><i class="bi bi-award text-warning"></i> Mis certificados</h4>
<div class="row g-3 mb-5">
    <?php if (mysqli_num_rows($certificados) == 0): ?>
        <div class="col-12"><div class="alert alert-info">Aún no tienes certificados. Aprueba el examen final de un curso para obtener uno.</div></div>
    <?php endif; ?>
    <?php while ($ce = mysqli_fetch_assoc($certificados)): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-3 text-white d-flex align-items-center justify-content-center" style="width:50px;height:50px;background:<?= e($ce['color']) ?>;font-size:1.5rem;">
                            <i class="bi <?= e($ce['icono']) ?>"></i>
                        </div>
                        <div>
                            <h6 class="mb-0"><?= e($ce['titulo']) ?></h6>
                            <small class="text-muted">Emitido: <?= fecha_corta($ce['fecha_emision']) ?></small>
                        </div>
                    </div>
                    <p class="small mb-2">Código: <code><?= e($ce['codigo']) ?></code> · Nota: <strong><?= e($ce['nota']) ?>%</strong></p>
                    <div class="d-flex gap-2">
                        <a href="certificado.php?id=<?= $ce['id'] ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> Vista previa</a>
                        <a href="certificado.php?id=<?= $ce['id'] ?>&imprimir=1" target="_blank" class="btn btn-warning btn-sm"><i class="bi bi-download"></i> Descargar PDF</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<!-- Historial -->
<h4><i class="bi bi-list-check"></i> Todos mis cursos</h4>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Curso</th><th>Inscripción</th><th>Progreso</th><th>Intentos</th><th>Estado</th><th>Nota</th><th></th></tr>
            </thead>
            <tbody>
            <?php while ($h = mysqli_fetch_assoc($historial)):
                $p = progreso_curso($conexion, $uid, $h['id']); ?>
                <tr>
                    <td><strong><?= e($h['titulo']) ?></strong><br><small class="text-muted"><?= e($h['categoria']) ?></small></td>
                    <td><?= fecha_corta($h['fecha_inscripcion']) ?></td>
                    <td style="min-width:130px;">
                        <div class="progress" style="height:8px;"><div class="progress-bar <?= color_progreso($p['porcentaje']) ?>" style="width:<?= $p['porcentaje'] ?>%"></div></div>
                        <small><?= $p['porcentaje'] ?>%</small>
                    </td>
                    <td><?= $h['intentos'] ?></td>
                    <td>
                        <?php if ($h['completado']): ?>
                            <span class="badge bg-success">Aprobado</span><br><small><?= fecha_corta($h['fecha_completado']) ?></small>
                        <?php else: ?>
                            <span class="badge bg-info text-dark">En curso</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $h['nota_final'] !== null ? e($h['nota_final']) . '%' : '-' ?></td>
                    <td><a href="curso.php?id=<?= $h['id'] ?>" class="btn btn-sm btn-outline-secondary">Abrir</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
