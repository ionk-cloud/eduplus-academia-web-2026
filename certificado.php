<?php
// Vista previa / descarga (imprimir como PDF) del certificado
require_once 'config/conexion.php';
requiere_rol();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$r = mysqli_query($conexion, "SELECT ce.*, u.nombre, c.titulo, c.duracion FROM certificados ce
                              INNER JOIN usuarios u ON u.id = ce.usuario_id
                              INNER JOIN cursos c ON c.id = ce.curso_id
                              WHERE ce.id = $id");
$cert = mysqli_fetch_assoc($r);

// Solo el dueño del certificado o el administrador lo pueden ver
if (!$cert || (!es_admin() && $cert['usuario_id'] != $_SESSION['usuario_id'])) {
    set_mensaje('danger', 'Certificado no encontrado.');
    redirigir('index.php');
}

$meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$t = strtotime($cert['fecha_emision']);
$fecha_texto = date('j', $t) . ' de ' . $meses[(int)date('n', $t)] . ' de ' . date('Y', $t);

$titulo_pagina = 'Certificado';
include 'includes/header.php';
?>

<div class="d-flex justify-content-between mb-3 no-imprimir">
    <a href="<?= es_admin() ? 'admin/index.php' : 'historial.php' ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    <button onclick="window.print()" class="btn btn-warning"><i class="bi bi-printer"></i> Descargar / Imprimir PDF</button>
</div>
<p class="small text-muted no-imprimir">Consejo: en la ventana de impresión elige <strong>"Guardar como PDF"</strong> y orientación <strong>horizontal</strong>.</p>

<div class="certificado shadow">
    <i class="bi bi-mortarboard-fill" style="font-size: 3rem; color:#b8860b;"></i>
    <p class="text-uppercase mb-0" style="letter-spacing:4px;"><?= NOMBRE_ACADEMIA ?></p>
    <h1 class="my-3">CERTIFICADO</h1>
    <p class="fs-5">Se otorga el presente certificado a:</p>
    <p class="nombre my-3"><?= e($cert['nombre']) ?></p>
    <p class="fs-5">por haber completado y aprobado satisfactoriamente el curso</p>
    <h3 class="fw-bold">"<?= e($cert['titulo']) ?>"</h3>
    <p>con una calificación de <strong><?= e($cert['nota']) ?>%</strong> y una duración de <?= e($cert['duracion']) ?>.</p>
    <p>Santo Domingo, <?= $fecha_texto ?></p>

    <div class="row mt-4">
        <div class="col-6"><div class="firma">Director Académico</div></div>
        <div class="col-6"><div class="firma">Coordinación de Cursos</div></div>
    </div>
    <p class="small text-muted mt-4 mb-0">Código de verificación: <?= e($cert['codigo']) ?></p>
</div>

<?php if (isset($_GET['imprimir'])): ?>
<script>window.onload = function () { window.print(); };</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
