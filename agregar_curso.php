<?php
// Agregar un curso nuevo con sus lecciones y su examen
require_once '../config/conexion.php';
requiere_rol('admin');
$titulo_pagina = 'Agregar curso';

$errores = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $datos = [
        'titulo'      => trim($_POST['titulo']),
        'descripcion' => trim($_POST['descripcion']),
        'categoria'   => trim($_POST['categoria']),
        'nivel'       => $_POST['nivel'],
        'duracion'    => trim($_POST['duracion']),
        'icono'       => $_POST['icono'],
        'color'       => $_POST['color'],
        'estado'      => $_POST['estado'] == 'borrador' ? 'borrador' : 'publicado'
    ];

    // Armar arreglo de lecciones
    $lecciones = [];
    if (isset($_POST['lec_titulo'])) {
        foreach ($_POST['lec_titulo'] as $i => $t) {
            $lecciones[] = [
                'titulo'    => trim($t),
                'contenido' => trim($_POST['lec_contenido'][$i]),
                'video'     => trim($_POST['lec_video'][$i])
            ];
        }
    }

    // Armar arreglo de preguntas
    $preguntas = [];
    if (isset($_POST['pre_texto'])) {
        foreach ($_POST['pre_texto'] as $i => $t) {
            $preguntas[] = [
                'pregunta' => trim($t),
                'a' => trim($_POST['pre_a'][$i]),
                'b' => trim($_POST['pre_b'][$i]),
                'c' => trim($_POST['pre_c'][$i]),
                'd' => trim($_POST['pre_d'][$i]),
                'correcta' => $_POST['pre_correcta'][$i]
            ];
        }
    }

    // Validaciones
    if ($datos['titulo'] == '') $errores[] = 'El título es obligatorio.';
    if ($datos['descripcion'] == '') $errores[] = 'La descripción es obligatoria.';
    if ($datos['categoria'] == '') $errores[] = 'La categoría es obligatoria.';
    $hay_leccion = false;
    foreach ($lecciones as $l) if ($l['titulo'] != '') $hay_leccion = true;
    if (!$hay_leccion) $errores[] = 'Agrega al menos una lección.';
    foreach ($lecciones as $n => $l) {
        if ($l['video'] != '' && !youtube_id($l['video'])) $errores[] = 'El enlace de video de la lección ' . ($n + 1) . ' no es un enlace válido de YouTube.';
    }

    if (empty($errores)) {
        $id = guardar_curso($conexion, $datos, $lecciones, $preguntas);
        set_mensaje('success', 'Curso "' . $datos['titulo'] . '" creado correctamente.');
        redirigir('admin/auditar_curso.php?id=' . $id);
    }
}

$iconos = [
    'bi-book' => 'Libro', 'bi-code-slash' => 'Código', 'bi-scissors' => 'Tijeras', 'bi-camera' => 'Cámara',
    'bi-brush' => 'Brocha', 'bi-person-standing-dress' => 'Modelaje', 'bi-calculator' => 'Calculadora',
    'bi-translate' => 'Idiomas', 'bi-music-note-beamed' => 'Música', 'bi-heart-pulse' => 'Salud',
    'bi-cup-hot' => 'Cocina', 'bi-file-earmark-spreadsheet' => 'Hoja de cálculo', 'bi-graph-up' => 'Negocios'
];

include '../includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-plus-circle"></i> Agregar curso nuevo</h2>

<?php if ($errores): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errores as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
<?php endif; ?>

<form method="POST">
    <!-- Datos generales -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">1. Información del curso</div>
        <div class="card-body row g-3">
            <div class="col-md-8">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" class="form-control" required value="<?= isset($_POST['titulo']) ? e($_POST['titulo']) : '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Categoría *</label>
                <input type="text" name="categoria" class="form-control" list="listaCategorias" required placeholder="Ej: Tecnología" value="<?= isset($_POST['categoria']) ? e($_POST['categoria']) : '' ?>">
                <datalist id="listaCategorias">
                    <option value="Tecnología"><option value="Ofimática"><option value="Belleza"><option value="Moda"><option value="Negocios"><option value="Idiomas"><option value="Arte">
                </datalist>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción *</label>
                <textarea name="descripcion" class="form-control" rows="3" required><?= isset($_POST['descripcion']) ? e($_POST['descripcion']) : '' ?></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nivel</label>
                <select name="nivel" class="form-select">
                    <option>Básico</option><option>Intermedio</option><option>Avanzado</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Duración</label>
                <input type="text" name="duracion" class="form-control" value="4 semanas">
            </div>
            <div class="col-md-2">
                <label class="form-label">Ícono</label>
                <select name="icono" class="form-select">
                    <?php foreach ($iconos as $clase => $nombre): ?><option value="<?= $clase ?>"><?= $nombre ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Color</label>
                <input type="color" name="color" class="form-control form-control-color w-100" value="#4f46e5">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select"><option value="publicado">Publicado</option><option value="borrador">Borrador</option></select>
            </div>
        </div>
    </div>

    <!-- Lecciones -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
            2. Lecciones (contenido teórico y video)
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="agregarLeccion()"><i class="bi bi-plus"></i> Agregar lección</button>
        </div>
        <div class="card-body" id="contenedorLecciones"></div>
    </div>

    <!-- Examen -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
            3. Examen final (opción múltiple)
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="agregarPregunta()"><i class="bi bi-plus"></i> Agregar pregunta</button>
        </div>
        <div class="card-body" id="contenedorPreguntas"></div>
    </div>

    <div class="text-end">
        <a href="cursos.php" class="btn btn-outline-secondary">Cancelar</a>
        <button class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Guardar curso</button>
    </div>
</form>

<!-- Plantillas que se copian con JavaScript -->
<template id="plantillaLeccion">
    <div class="border rounded p-3 mb-3 bloque-leccion bg-light">
        <div class="d-flex justify-content-between mb-2">
            <strong class="numero-bloque">Lección</strong>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.bloque-leccion').remove(); renumerar();"><i class="bi bi-x"></i></button>
        </div>
        <input type="text" name="lec_titulo[]" class="form-control mb-2" placeholder="Título de la lección" required>
        <textarea name="lec_contenido[]" class="form-control mb-2" rows="4" placeholder="Contenido teórico de la lección"></textarea>
        <input type="url" name="lec_video[]" class="form-control" placeholder="Enlace de YouTube (opcional) Ej: https://www.youtube.com/watch?v=...">
    </div>
</template>

<template id="plantillaPregunta">
    <div class="border rounded p-3 mb-3 bloque-pregunta bg-light">
        <div class="d-flex justify-content-between mb-2">
            <strong class="numero-bloque">Pregunta</strong>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.bloque-pregunta').remove(); renumerar();"><i class="bi bi-x"></i></button>
        </div>
        <input type="text" name="pre_texto[]" class="form-control mb-2" placeholder="Escribe la pregunta" required>
        <div class="row g-2">
            <div class="col-md-6"><input type="text" name="pre_a[]" class="form-control" placeholder="Opción A" required></div>
            <div class="col-md-6"><input type="text" name="pre_b[]" class="form-control" placeholder="Opción B" required></div>
            <div class="col-md-6"><input type="text" name="pre_c[]" class="form-control" placeholder="Opción C" required></div>
            <div class="col-md-6"><input type="text" name="pre_d[]" class="form-control" placeholder="Opción D" required></div>
            <div class="col-md-4">
                <select name="pre_correcta[]" class="form-select">
                    <option value="A">Correcta: A</option><option value="B">Correcta: B</option>
                    <option value="C">Correcta: C</option><option value="D">Correcta: D</option>
                </select>
            </div>
        </div>
    </div>
</template>

<script>
// Al cargar la página se crean una lección y una pregunta vacías
document.addEventListener('DOMContentLoaded', function () {
    agregarLeccion();
    agregarPregunta();
});
</script>

<?php include '../includes/footer.php'; ?>
