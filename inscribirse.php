<?php
// Inscribe al estudiante en un curso y lo manda a la primera lección
require_once 'config/conexion.php';
requiere_rol('estudiante');

$curso_id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$usuario_id = (int)$_SESSION['usuario_id'];

$r = mysqli_query($conexion, "SELECT id, titulo FROM cursos WHERE id = $curso_id AND estado = 'publicado'");
$curso = mysqli_fetch_assoc($r);
if (!$curso) {
    set_mensaje('danger', 'El curso no existe.');
    redirigir('index.php');
}

if (!esta_inscrito($conexion, $usuario_id, $curso_id)) {
    mysqli_query($conexion, "INSERT INTO inscripciones (usuario_id, curso_id) VALUES ($usuario_id, $curso_id)");
    set_mensaje('success', 'Te inscribiste en "' . $curso['titulo'] . '". ¡Comienza con la primera lección!');
}

redirigir('curso.php?id=' . $curso_id);
