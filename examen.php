<?php
// Examen final del curso con barra de progreso (estilo Cisco NetAcad)
require_once 'config/conexion.php';
requiere_rol('estudiante');

$uid      = (int)$_SESSION['usuario_id'];
$curso_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!esta_inscrito($conexion, $uid, $curso_id)) {
    set_mensaje('warning', 'No estás inscrito en este curso.');
    redirigir('index.php');
}

$r = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $curso_id");
$curso = mysqli_fetch_assoc($r);

$p = progreso_curso($conexion, $uid, $curso_id);
if ($p['vistas'] < $p['total_lecciones']) {
    set_mensaje('warning', 'Debes completar todas las lecciones antes de presentar el examen.');
    redirigir('curso.php?id=' . $curso_id);
}

$preguntas = [];
$r = mysqli_query($conexion, "SELECT * FROM preguntas WHERE curso_id = $curso_id ORDER BY id");
while ($fila = mysqli_fetch_assoc($r)) $preguntas[] = $fila;
$total = count($preguntas);

$resultado = null;

// ---------- Corregir el examen ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $total > 0) {
    $respuestas = isset($_POST['respuesta']) ? $_POST['respuesta'] : [];
    $correctas = 0;
    foreach ($preguntas as $preg) {
        $resp = isset($respuestas[$preg['id']]) ? $respuestas[$preg['id']] : '';
        if ($resp == $preg['correcta']) $correctas++;
    }
    $nota = round(($correctas / $total) * 100, 2);
    $aprobado = $nota >= NOTA_APROBATORIA ? 1 : 0;

    mysqli_query($conexion, "INSERT INTO intentos_examen (usuario_id, curso_id, nota, correctas, total, aprobado)
                             VALUES ($uid, $curso_id, $nota, $correctas, $total, $aprobado)");

    if ($aprobado) {
        // Marcar curso completado (se guarda la mejor nota)
        mysqli_query($conexion, "UPDATE inscripciones SET completado = 1,
                                 nota_final = GREATEST(IFNULL(nota_final, 0), $nota),
                                 fecha_completado = IFNULL(fecha_completado, NOW())
                                 WHERE usuario_id = $uid AND curso_id = $curso_id");

        // Generar certificado si no existe
        $r = mysqli_query($conexion, "SELECT id FROM certificados WHERE usuario_id = $uid AND curso_id = $curso_id");
        if (mysqli_num_rows($r) == 0) {
            $codigo = 'CERT-' . date('Y') . '-' . strtoupper(substr(md5($uid . '-' . $curso_id . '-' . time()), 0, 6));
            mysqli_query($conexion, "INSERT INTO certificados (usuario_id, curso_id, codigo, nota) VALUES ($uid, $curso_id, '$codigo', $nota)");
        } else {
            mysqli_query($conexion, "UPDATE certificados SET nota = GREATEST(nota, $nota) WHERE usuario_id = $uid AND curso_id = $curso_id");
        }
    }

    $resultado = ['nota' => $nota, 'correctas' => $correctas, 'aprobado' => $aprobado, 'respuestas' => $respuestas];
}

// Intentos anteriores
$intentos = mysqli_query($conexion, "SELECT * FROM intentos_examen WHERE usuario_id = $uid AND curso_id = $curso_id ORDER BY fecha DESC LIMIT 5");

$titulo_pagina = 'Examen - ' . $curso['titulo'];
include 'includes/header.php';
$letras = ['A' => 'opcion_a', 'B' => 'opcion_b', 'C' => 'opcion_c', 'D' => 'opcion_d'];
?>

<a href="curso.php?id=<?= $curso_id ?>" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Volver al curso</a>
<h3 class="mb-3"><i class="bi bi-ui-checks"></i> Examen final: <?= e($curso['titulo']) ?></h3>

<?php if ($total == 0): ?>
    <div class="alert alert-info">Este curso todavía no tiene preguntas de examen.</div>

<?php elseif ($resultado): ?>
    <!-- ========== RESULTADO ========== -->
    <div class="card border-0 shadow-sm mb-4 text-center">
        <div class="card-body p-4">
            <?php if ($resultado['aprobado']): ?>
                <i class="bi bi-trophy-fill text-warning" style="font-size: 4rem;"></i>
                <h2 class="text-success">¡Felicidades, aprobaste!</h2>
            <?php else: ?>
                <i class="bi bi-emoji-frown text-danger" style="font-size: 4rem;"></i>
                <h2 class="text-danger">No alcanzaste la nota mínima</h2>
            <?php endif; ?>
            <p class="fs-4 mb-1">Tu nota: <strong><?= $resultado['nota'] ?>%</strong></p>
            <p class="text-muted"><?= $resultado['correctas'] ?> de <?= $total ?> respuestas correctas · Nota mínima: <?= NOTA_APROBATORIA ?>%</p>
            <div class="progress mx-auto mb-3" style="height: 20px; max-width: 400px;">
                <div class="progress-bar <?= $resultado['aprobado'] ? 'bg-success' : 'bg-danger' ?>" style="width: <?= $resultado['nota'] ?>%"><?= $resultado['nota'] ?>%</div>
            </div>
            <?php if ($resultado['aprobado']):
                $r = mysqli_query($conexion, "SELECT id FROM certificados WHERE usuario_id = $uid AND curso_id = $curso_id");
                $cert = mysqli_fetch_assoc($r); ?>
                <a href="certificado.php?id=<?= $cert['id'] ?>" class="btn btn-warning btn-lg"><i class="bi bi-award"></i> Ver mi certificado</a>
            <?php else: ?>
                <a href="curso.php?id=<?= $curso_id ?>" class="btn btn-outline-primary">Repasar lecciones</a>
                <a href="examen.php?id=<?= $curso_id ?>" class="btn btn-primary">Intentar de nuevo</a>
            <?php endif; ?>
        </div>
    </div>

    <h5>Revisión de respuestas</h5>
    <?php foreach ($preguntas as $i => $preg):
        $resp = isset($resultado['respuestas'][$preg['id']]) ? $resultado['respuestas'][$preg['id']] : '';
        if (!isset($letras[$resp])) $resp = '';
        $ok = $resp == $preg['correcta']; ?>
        <div class="card border-0 shadow-sm mb-2 <?= $ok ? 'revision-correcta' : 'revision-incorrecta' ?>">
            <div class="card-body py-2">
                <strong><?= $i + 1 ?>. <?= e($preg['pregunta']) ?></strong><br>
                <span class="small">Tu respuesta: <?= $resp ? e($resp . ') ' . $preg[$letras[$resp]]) : '<em>Sin responder</em>' ?>
                <?= $ok ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-x-circle-fill text-danger"></i>' ?></span>
                <?php if (!$ok): ?><br><span class="small text-success">Correcta: <?= e($preg['correcta'] . ') ' . $preg[$letras[$preg['correcta']]]) ?></span><?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

<?php else: ?>
    <!-- ========== EXAMEN ========== -->
    <?php if ($p['aprobado']): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> Ya aprobaste este examen. Puedes repetirlo para practicar; se guardará tu mejor nota.</div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card examen-caja shadow-sm">
                <div class="card-body p-4">
                    <!-- Barra de progreso del examen -->
                    <div class="d-flex justify-content-between small mb-1">
                        <span id="textoPregunta">Pregunta 1 de <?= $total ?></span>
                        <span id="textoRespondidas">0 de <?= $total ?> respondidas</span>
                    </div>
                    <div class="progress mb-4" style="height: 10px;">
                        <div class="progress-bar bg-primary" id="barraExamen" style="width: 0%"></div>
                    </div>

                    <form method="POST" id="formExamen">
                        <?php foreach ($preguntas as $i => $preg): ?>
                            <div class="pregunta <?= $i == 0 ? 'visible' : '' ?>" data-num="<?= $i ?>">
                                <h5 class="mb-3"><?= $i + 1 ?>. <?= e($preg['pregunta']) ?></h5>
                                <?php foreach ($letras as $letra => $campo): ?>
                                    <label class="opcion">
                                        <input type="radio" name="respuesta[<?= $preg['id'] ?>]" value="<?= $letra ?>">
                                        <strong><?= $letra ?>)</strong> <?= e($preg[$campo]) ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="btnAnterior"><i class="bi bi-arrow-left"></i> Anterior</button>
                            <button type="button" class="btn btn-primary" id="btnSiguiente">Siguiente <i class="bi bi-arrow-right"></i></button>
                            <button type="submit" class="btn btn-success d-none" id="btnFinalizar"><i class="bi bi-send"></i> Finalizar examen</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white fw-bold">Navegación</div>
                <div class="card-body navegador-preguntas" id="navegador">
                    <?php for ($i = 0; $i < $total; $i++): ?>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-ir="<?= $i ?>"><?= $i + 1 ?></button>
                    <?php endfor; ?>
                    <p class="small text-muted mt-2 mb-0">
                        <span class="badge bg-primary">&nbsp;</span> actual &nbsp;
                        <span class="badge bg-success">&nbsp;</span> respondida
                    </p>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Intentos anteriores</div>
                <ul class="list-group list-group-flush small">
                    <?php if (mysqli_num_rows($intentos) == 0): ?><li class="list-group-item text-muted">Ninguno todavía.</li><?php endif; ?>
                    <?php while ($it = mysqli_fetch_assoc($intentos)): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= fecha_corta($it['fecha']) ?></span>
                            <span class="badge <?= $it['aprobado'] ? 'bg-success' : 'bg-danger' ?>"><?= $it['nota'] ?>%</span>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
