<?php
// Listado de estudiantes y su avance general
require_once '../config/conexion.php';
requiere_rol('admin');
$titulo_pagina = 'Estudiantes';

$estudiantes = mysqli_query($conexion, "SELECT u.*,
    (SELECT COUNT(*) FROM inscripciones i WHERE i.usuario_id = u.id) AS cursos,
    (SELECT COUNT(*) FROM inscripciones i WHERE i.usuario_id = u.id AND i.completado = 1) AS completados,
    (SELECT COUNT(*) FROM certificados c WHERE c.usuario_id = u.id) AS certificados,
    (SELECT ROUND(AVG(nota),1) FROM intentos_examen ie WHERE ie.usuario_id = u.id) AS promedio
    FROM usuarios u WHERE u.rol = 'estudiante' ORDER BY u.fecha_registro DESC");

$certificados = mysqli_query($conexion, "SELECT ce.id, ce.codigo, ce.nota, ce.fecha_emision, u.nombre, c.titulo
    FROM certificados ce INNER JOIN usuarios u ON u.id = ce.usuario_id INNER JOIN cursos c ON c.id = ce.curso_id
    ORDER BY ce.fecha_emision DESC");

include '../includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-people"></i> Estudiantes</h2>

<div class="card border-0 shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Registro</th><th>Cursos</th><th>Completados</th><th>Certificados</th><th>Promedio</th></tr></thead>
            <tbody>
            <?php while ($s = mysqli_fetch_assoc($estudiantes)): ?>
                <tr>
                    <td><?= e($s['nombre']) ?></td>
                    <td><?= e($s['email']) ?></td>
                    <td><?= e($s['telefono']) ?></td>
                    <td><?= fecha_corta($s['fecha_registro']) ?></td>
                    <td><?= $s['cursos'] ?></td>
                    <td><?= $s['completados'] ?></td>
                    <td><?= $s['certificados'] ?></td>
                    <td><?= $s['promedio'] !== null ? $s['promedio'] . '%' : '-' ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<h4><i class="bi bi-award"></i> Certificados emitidos</h4>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Código</th><th>Estudiante</th><th>Curso</th><th>Nota</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
            <?php while ($c = mysqli_fetch_assoc($certificados)): ?>
                <tr>
                    <td><code><?= e($c['codigo']) ?></code></td>
                    <td><?= e($c['nombre']) ?></td>
                    <td><?= e($c['titulo']) ?></td>
                    <td><?= e($c['nota']) ?>%</td>
                    <td><?= fecha_corta($c['fecha_emision']) ?></td>
                    <td><a href="../certificado.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-eye"></i></a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
