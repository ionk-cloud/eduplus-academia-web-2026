<?php
// =============================================
//  Funciones generales del sistema
// =============================================

// Escapar texto para mostrarlo en HTML (evita XSS)
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Redirigir a otra página
function redirigir($ruta) {
    header("Location: " . BASE_URL . $ruta);
    exit;
}

// Saber si hay una sesión iniciada
function esta_logueado() {
    return isset($_SESSION['usuario_id']);
}

function es_admin() {
    return esta_logueado() && $_SESSION['rol'] == 'admin';
}

function es_estudiante() {
    return esta_logueado() && $_SESSION['rol'] == 'estudiante';
}

// Proteger páginas: si no tiene el rol correcto lo manda al login
function requiere_rol($rol = null) {
    if (!esta_logueado()) {
        set_mensaje('warning', 'Debes iniciar sesión para entrar a esa sección.');
        redirigir('login.php');
    }
    if ($rol != null && $_SESSION['rol'] != $rol) {
        set_mensaje('danger', 'No tienes permiso para entrar a esa sección.');
        redirigir('index.php');
    }
}

// Mensajes flash (se muestran una sola vez)
function set_mensaje($tipo, $texto) {
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

function mostrar_mensaje() {
    if (isset($_SESSION['mensaje'])) {
        $m = $_SESSION['mensaje'];
        echo '<div class="alert alert-' . e($m['tipo']) . ' alert-dismissible fade show" role="alert">'
            . e($m['texto'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['mensaje']);
    }
}

// Sacar el ID de un video de YouTube a partir de cualquier enlace
function youtube_id($url) {
    if (empty($url)) return null;
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
        return $m[1];
    }
    return null;
}

// Calcula el progreso del estudiante en un curso.
// Cada lección cuenta como un paso y el examen aprobado cuenta como el último paso.
function progreso_curso($conexion, $usuario_id, $curso_id) {
    $usuario_id = (int)$usuario_id;
    $curso_id   = (int)$curso_id;

    $r = mysqli_query($conexion, "SELECT COUNT(*) AS t FROM lecciones WHERE curso_id = $curso_id");
    $total_lecciones = (int)mysqli_fetch_assoc($r)['t'];

    $r = mysqli_query($conexion, "SELECT COUNT(*) AS v FROM lecciones_vistas lv
                                  INNER JOIN lecciones l ON l.id = lv.leccion_id
                                  WHERE lv.usuario_id = $usuario_id AND l.curso_id = $curso_id");
    $vistas = (int)mysqli_fetch_assoc($r)['v'];

    $r = mysqli_query($conexion, "SELECT completado FROM inscripciones WHERE usuario_id = $usuario_id AND curso_id = $curso_id");
    $fila = mysqli_fetch_assoc($r);
    $examen_aprobado = $fila && $fila['completado'] == 1 ? 1 : 0;

    $total_pasos = $total_lecciones + 1;
    $hechos = $vistas + $examen_aprobado;
    $porcentaje = $total_pasos > 0 ? round(($hechos / $total_pasos) * 100) : 0;

    return [
        'porcentaje'      => $porcentaje,
        'vistas'          => $vistas,
        'total_lecciones' => $total_lecciones,
        'aprobado'        => $examen_aprobado
    ];
}

// Revisa si el estudiante está inscrito en un curso
function esta_inscrito($conexion, $usuario_id, $curso_id) {
    $usuario_id = (int)$usuario_id;
    $curso_id   = (int)$curso_id;
    $r = mysqli_query($conexion, "SELECT id FROM inscripciones WHERE usuario_id = $usuario_id AND curso_id = $curso_id");
    return mysqli_num_rows($r) > 0;
}

// Color de la barra de progreso según el porcentaje
function color_progreso($p) {
    if ($p >= 100) return 'bg-success';
    if ($p >= 50)  return 'bg-info';
    return 'bg-warning';
}

// Guarda un curso completo (datos + lecciones + preguntas). Devuelve el id del curso.
// La usa "Agregar curso" (admin/agregar_curso.php).
function guardar_curso($conexion, $datos, $lecciones, $preguntas) {
    $stmt = mysqli_prepare($conexion, "INSERT INTO cursos (titulo, descripcion, categoria, nivel, duracion, icono, color, estado)
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $datos['titulo'], $datos['descripcion'], $datos['categoria'],
        $datos['nivel'], $datos['duracion'], $datos['icono'], $datos['color'], $datos['estado']);
    mysqli_stmt_execute($stmt);
    $curso_id = mysqli_insert_id($conexion);

    $orden = 1;
    $stmt = mysqli_prepare($conexion, "INSERT INTO lecciones (curso_id, orden, titulo, contenido, video_url) VALUES (?, ?, ?, ?, ?)");
    foreach ($lecciones as $l) {
        $l += ['titulo' => '', 'contenido' => '', 'video' => ''];
        if (trim($l['titulo']) == '') continue;
        $video = trim($l['video']) != '' ? trim($l['video']) : null;
        mysqli_stmt_bind_param($stmt, "iisss", $curso_id, $orden, $l['titulo'], $l['contenido'], $video);
        mysqli_stmt_execute($stmt);
        $orden++;
    }

    $stmt = mysqli_prepare($conexion, "INSERT INTO preguntas (curso_id, pregunta, opcion_a, opcion_b, opcion_c, opcion_d, correcta) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($preguntas as $p) {
        $p += ['pregunta' => '', 'a' => '', 'b' => '', 'c' => '', 'd' => '', 'correcta' => 'A'];
        if (trim($p['pregunta']) == '') continue;
        $correcta = strtoupper(substr($p['correcta'], 0, 1));
        if (!in_array($correcta, ['A', 'B', 'C', 'D'])) $correcta = 'A';
        mysqli_stmt_bind_param($stmt, "issssss", $curso_id, $p['pregunta'], $p['a'], $p['b'], $p['c'], $p['d'], $correcta);
        mysqli_stmt_execute($stmt);
    }
    return $curso_id;
}

// Formato de fecha sencillo: 30/11/2026
function fecha_corta($fecha) {
    return $fecha ? date('d/m/Y', strtotime($fecha)) : '-';
}
