<?php
// Gestionar cursos: listar, publicar/ocultar y eliminar
require_once '../config/conexion.php';
requiere_rol('admin');
$titulo_pagina = 'Gestionar cursos';

// Eliminar curso (por POST para mayor seguridad)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar'])) {
    $id = (int)$_POST['eliminar'];
    $r = mysqli_query($conexion, "SELECT titulo FROM cursos WHERE id = $id");
    $c = mysqli_fetch_assoc($r);
    if ($c) {
        // Las lecciones, preguntas, inscripciones y certificados se borran en cascada
        mysqli_query($conexion, "DELETE FROM cursos WHERE id = $id");
        set_mensaje('success', 'Se eliminó el curso "' . $c['titulo'] . '".');
    }
    redirigir('admin/cursos.php');
}

// Cambiar estado publicado / borrador
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_estado'])) {
    $id = (int)$_POST['cambiar_estado'];
    mysqli_query($conexion, "UPDATE cursos SET estado = IF(estado = 'publicado', 'borrador', 'publicado') WHERE id = $id");
    set_mensaje('info', 'Estado del curso actualizado.');
    redirigir('admin/cursos.php');
}

$cursos = mysqli_query($conexion, "SELECT c.*,
    (SELECT COUNT(*) FROM lecciones l WHERE l.curso_id = c.id) AS lecciones,
    (SELECT COUNT(*) FROM preguntas p WHERE p.curso_id = c.id) AS preguntas,
    (SELECT COUNT(*) FROM inscripciones i WHERE i.curso_id = c.id) AS inscritos
    FROM cursos c ORDER BY c.fecha_creacion DESC");

include '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h2 class="mb-0"><i class="bi bi-collection"></i> Gestionar cursos</h2>
    <a href="agregar_curso.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Agregar curso</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Curso</th><th>Categoría</th><th>Lecciones</th><th>Preguntas</th><th>Inscritos</th><th>Estado</th><th class="text-end">Acciones</th></tr>
            </thead>
            <tbody>
            <?php while ($c = mysqli_fetch_assoc($cursos)): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td>
                        <span class="d-inline-flex align-items-center justify-content-center rounded text-white me-2" style="width:32px;height:32px;background:<?= e($c['color']) ?>"><i class="bi <?= e($c['icono']) ?>"></i></span>
                        <strong><?= e($c['titulo']) ?></strong>
                    </td>
                    <td><?= e($c['categoria']) ?></td>
                    <td><?= $c['lecciones'] ?></td>
                    <td><?= $c['preguntas'] ?></td>
                    <td><?= $c['inscritos'] ?></td>
                    <td><span class="badge <?= $c['estado'] == 'publicado' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= e($c['estado']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="auditar_curso.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-dark" title="Auditar"><i class="bi bi-clipboard-data"></i></a>
                        <a href="../curso_detalle.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Ver"><i class="bi bi-eye"></i></a>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="cambiar_estado" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-outline-secondary" title="<?= $c['estado'] == 'publicado' ? 'Ocultar (borrador)' : 'Publicar' ?>">
                                <i class="bi <?= $c['estado'] == 'publicado' ? 'bi-eye-slash' : 'bi-upload' ?>"></i>
                            </button>
                        </form>
                        <form method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este curso? Se borrarán también sus lecciones, exámenes, inscripciones y certificados.');">
                            <input type="hidden" name="eliminar" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
